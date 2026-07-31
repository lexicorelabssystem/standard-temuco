<?php
declare(strict_types=1);
namespace StandardCore\Admin;

final class ContentEditor
{
    private const TYPES=array('post','page','slide','eventos','galerias','comunicados','personal','organigrama','zonas_seguridad','formularios');
    public static function register():void
    {
        add_filter('use_block_editor_for_post_type',static fn(bool $use,string $type):bool=>in_array($type,self::TYPES,true)?false:$use,20,2);
        add_action('add_meta_boxes',array(self::class,'boxes'));
        add_action('save_post',array(self::class,'save'),20,2);
        add_action('admin_enqueue_scripts',array(self::class,'assets'));
        add_filter('tiny_mce_before_init',static function(array $s):array{$s['menubar']='file edit view insert format tools table';$s['browser_spellcheck']=true;$s['paste_data_images']=true;return $s;});
        add_filter('mce_buttons',static fn(array $b):array=>array('formatselect','bold','italic','blockquote','bullist','numlist','alignleft','aligncenter','alignright','link','unlink','wp_more','fullscreen','wp_adv'));
        add_filter('mce_buttons_2',static fn(array $b):array=>array('fontselect','fontsizeselect','outdent','indent','pastetext','removeformat','charmap','hr','forecolor','table','undo','redo','help'));
    }
    public static function assets(string $hook):void
    {
        if(!in_array($hook,array('post.php','post-new.php'),true))return;
        $screen=get_current_screen();if(!$screen||!in_array($screen->post_type,self::TYPES,true))return;
        wp_enqueue_media();
        wp_enqueue_style('standard-editor',plugins_url('assets/content-editor.css',STANDARD_CORE_FILE),array(),STANDARD_CORE_VERSION);
        wp_enqueue_script('standard-editor',plugins_url('assets/content-editor.js',STANDARD_CORE_FILE),array('jquery'),STANDARD_CORE_VERSION,true);
        wp_localize_script('standard-editor','standardContentEditor',array('title'=>__('Seleccionar archivo','standard-core'),'button'=>__('Usar este archivo','standard-core')));
    }
    public static function boxes():void
    {
        add_meta_box('standard-image-options',__('Opciones de imagen','standard-core'),array(self::class,'imageBox'),self::TYPES,'side');
        add_meta_box('standard-page-fields',__('Documentos y contenido adicional','standard-core'),array(self::class,'pageBox'),'page','normal');
        add_meta_box('standard-event-fields',__('Datos del evento','standard-core'),array(self::class,'eventBox'),'eventos','side','high');
        add_meta_box('standard-gallery-fields',__('Contenido de la galeria','standard-core'),array(self::class,'galleryBox'),'galerias','normal');
    }
    public static function imageBox(\WP_Post $p):void
    {self::nonce();self::field('bajada_imagen',__('Bajada de imagen','standard-core'),get_post_meta($p->ID,'bajada_imagen',true),'area');}
    public static function pageBox(\WP_Post $p):void
    {
        self::nonce();self::field('documentos',__('Documentos','standard-core'),get_post_meta($p->ID,'documentos',true),'media');
        foreach(array('bloques'=>__('Bloques adicionales','standard-core'),'objetivos'=>__('Objetivos','standard-core'),'equipo'=>__('Equipo','standard-core'))as$key=>$label)self::field($key,$label,get_post_meta($p->ID,$key,true),'editor');
        self::field('titulo_objetivos',__('Titulo de objetivos','standard-core'),get_post_meta($p->ID,'titulo_objetivos',true));
        self::field('persona',__('Persona relacionada','standard-core'),get_post_meta($p->ID,'persona',true));
    }
    public static function eventBox(\WP_Post $p):void
    {
        self::nonce();$v=(string)get_post_meta($p->ID,'fecha',true);$t=strtotime($v);
        printf('<p><label for=standard-fecha><strong>%s</strong></label></p><input class=widefat type=datetime-local id=standard-fecha name=standard_fields[fecha] value=%s>',esc_html__('Fecha y hora','standard-core'),esc_attr($t?wp_date('Y-m-d\TH:i',$t):''));
    }
    public static function galleryBox(\WP_Post $p):void
    {
        self::nonce();
        foreach(array('tipo'=>__('Tipo de galeria','standard-core'),'tipo_de_galeria_de_imagenes'=>__('Diseno de galeria','standard-core'),'album_facebook'=>__('Album de Facebook','standard-core'))as$key=>$label)self::field($key,$label,get_post_meta($p->ID,$key,true));
        foreach(array('imagenes'=>__('Imagenes','standard-core'),'videos'=>__('Videos','standard-core'))as$key=>$label){$v=get_post_meta($p->ID,$key,true);self::field($key,$label,is_array($v)?implode(',',$v):$v,'media',true);}
    }
    private static function field(string $key,string $label,$value,string $type='text',bool $multiple=false):void
    {
        $value=is_scalar($value)?(string)$value:'';
        echo '<div class="standard-field"><p><strong>'.esc_html($label).'</strong></p>';
        if('editor'===$type) wp_editor($value,'standard_'.$key,array('textarea_name'=>'standard_fields['.$key.']','textarea_rows'=>7,'media_buttons'=>true,'teeny'=>false));
        elseif('area'===$type) echo '<textarea class="widefat" rows="4" name="standard_fields['.esc_attr($key).']">'.esc_textarea($value).'</textarea>';
        else { echo '<div class="standard-media-field" data-multiple="'.($multiple?'1':'0').'"><input class="widefat standard-media-value" type="text" name="standard_fields['.esc_attr($key).']" value="'.esc_attr($value).'">'; if('media'===$type) echo '<p><button type="button" class="button standard-select-media">Seleccionar</button> <button type="button" class="button-link-delete standard-clear-media">Limpiar</button></p>'; echo '</div>'; }
        echo '</div>';
    }
    private static function nonce():void { static $done=false; if(!$done){wp_nonce_field('standard_save_fields','standard_fields_nonce');$done=true;} }
    public static function save(int $id,\WP_Post $post):void
    {
        if(!in_array($post->post_type,self::TYPES,true)||!isset($_POST['standard_fields_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['standard_fields_nonce'])),'standard_save_fields')||(defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE)||!current_user_can('edit_post',$id))return;
        $input=isset($_POST['standard_fields'])&&is_array($_POST['standard_fields'])?wp_unslash($_POST['standard_fields']):array();
        $allowed=array('bajada_imagen','documentos','bloques','titulo_objetivos','objetivos','equipo','persona','fecha','tipo','tipo_de_galeria_de_imagenes','album_facebook','imagenes','videos');
        foreach($input as $key=>$value){$key=sanitize_key($key);if(!in_array($key,$allowed,true))continue;if(in_array($key,array('imagenes','videos'),true))$value=array_values(array_filter(array_map('absint',preg_split('/[\s,]+/',(string)$value))));elseif(in_array($key,array('documentos','bloques','objetivos','equipo'),true))$value=wp_kses_post((string)$value);elseif('album_facebook'===$key)$value=esc_url_raw((string)$value);else$value=sanitize_text_field(str_replace('T',' ',(string)$value));if(''===$value||array()===$value)delete_post_meta($id,$key);else update_post_meta($id,$key,$value);}
    }}
