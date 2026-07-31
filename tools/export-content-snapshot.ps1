$ErrorActionPreference = 'Stop'
$siteRoot = Split-Path -Parent $PSScriptRoot
$configPath = Join-Path $siteRoot 'wp-config.php'
$snapshotPath = Join-Path $siteRoot 'database'
if (-not (Test-Path $configPath)) { throw 'Falta wp-config.php local.' }
$config = Get-Content $configPath -Raw
$database = [regex]::Match($config, "define\(\s*'DB_NAME'\s*,\s*'([^']*)'").Groups[1].Value
$username = [regex]::Match($config, "define\(\s*'DB_USER'\s*,\s*'([^']*)'").Groups[1].Value
$password = [regex]::Match($config, "define\(\s*'DB_PASSWORD'\s*,\s*'([^']*)'").Groups[1].Value
$mysqlRoot = 'C:\xampp\mysql\bin'
if (-not $database -or -not $username) { throw 'No fue posible leer la base local.' }
New-Item -ItemType Directory -Path $snapshotPath -Force | Out-Null
$dump = Join-Path $snapshotPath 'content-current.sql'
& (Join-Path $mysqlRoot 'mysqldump.exe') --host=127.0.0.1 --user=$username "--password=$password" --default-character-set=utf8mb4 --skip-comments --single-transaction --result-file=$dump $database std_posts std_postmeta std_terms std_termmeta std_term_taxonomy std_term_relationships std_links
if ($LASTEXITCODE -ne 0) { throw 'Fallo mysqldump.' }
$allowed = @('blogname','blogdescription','show_on_front','page_on_front','page_for_posts','permalink_structure','stylesheet','template','theme_mods_standard-school','standard_institutional','standard_contact_form_schema','standard_content_model_version')
$quoted = ($allowed | ForEach-Object { "'$_'" }) -join ','
$options = & (Join-Path $mysqlRoot 'mysql.exe') --host=127.0.0.1 --user=$username "--password=$password" --database=$database --batch --raw --skip-column-names --execute="SELECT JSON_OBJECT('option_name',option_name,'option_value',option_value,'autoload',autoload) FROM std_options WHERE option_name IN ($quoted) ORDER BY option_name;"
[IO.File]::WriteAllLines((Join-Path $snapshotPath 'site-options.jsonl'), [string[]]$options, [Text.UTF8Encoding]::new($false))
$media = & (Join-Path $mysqlRoot 'mysql.exe') --host=127.0.0.1 --user=$username "--password=$password" --database=$database --batch --raw --execute="SELECT p.ID,p.post_title,m.meta_value AS relative_path FROM std_posts p JOIN std_postmeta m ON m.post_id=p.ID AND m.meta_key='_wp_attached_file' WHERE p.post_type='attachment' ORDER BY p.ID;"
[IO.File]::WriteAllLines((Join-Path $snapshotPath 'media-manifest.tsv'), [string[]]$media, [Text.UTF8Encoding]::new($false))
Write-Host 'Snapshot actualizado sin usuarios, sesiones ni credenciales.' -ForegroundColor Green
