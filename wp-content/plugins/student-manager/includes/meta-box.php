<?php

function sm_add_meta_box() {
    add_meta_box(
        'student_info',
        'Thông tin sinh viên',
        'sm_meta_box_html',
        'student'
    );
}

add_action('add_meta_boxes','sm_add_meta_box');

function sm_meta_box_html($post){

    wp_nonce_field('sm_save_student','sm_nonce');

    $mssv = get_post_meta($post->ID,'mssv',true);
    $class = get_post_meta($post->ID,'class',true);
    $birthday = get_post_meta($post->ID,'birthday',true);
?>
<p>
<label>MSSV</label><br>
<input type="text" name="mssv" value="<?php echo esc_attr($mssv); ?>">
</p>

<p>
<label>Lớp/Chuyên ngành</label><br>
<select name="class">
<option value="CNTT" <?php selected($class,'CNTT'); ?>>CNTT</option>
<option value="Kinh tế" <?php selected($class,'Kinh tế'); ?>>Kinh tế</option>
<option value="Marketing" <?php selected($class,'Marketing'); ?>>Marketing</option>
</select>
</p>

<p>
<label>Ngày sinh</label><br>
<input type="date" name="birthday" value="<?php echo esc_attr($birthday); ?>">
</p>
<?php
}
function sm_save_student_meta($post_id){

    if(!isset($_POST['sm_nonce'])) return;
    if(!wp_verify_nonce($_POST['sm_nonce'],'sm_save_student')) return;

    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if(isset($_POST['mssv'])){
        update_post_meta(
            $post_id,
            'mssv',
            sanitize_text_field($_POST['mssv'])
        );
    }

    if(isset($_POST['class'])){
        update_post_meta(
            $post_id,
            'class',
            sanitize_text_field($_POST['class'])
        );
    }

    if(isset($_POST['birthday'])){
        update_post_meta(
            $post_id,
            'birthday',
            sanitize_text_field($_POST['birthday'])
        );
    }
}

add_action('save_post','sm_save_student_meta');