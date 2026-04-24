<?php

function sm_student_shortcode(){

    $args = array(
        'post_type' => 'student',
        'posts_per_page' => -1
    );

    $query = new WP_Query($args);

    ob_start();

    if($query->have_posts()){

        echo '<table class="student-table">';
        echo '<tr>
                <th>STT</th>
                <th>MSSV</th>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Ngày sinh</th>
              </tr>';

        $stt = 1;

        while($query->have_posts()){
            $query->the_post();

            $id = get_the_ID();

            echo '<tr>';
            echo '<td>'.$stt++.'</td>';
            echo '<td>'.esc_html(get_post_meta($id,'mssv',true)).'</td>';
            echo '<td>'.get_the_title().'</td>';
            echo '<td>'.esc_html(get_post_meta($id,'class',true)).'</td>';
            echo '<td>'.esc_html(get_post_meta($id,'birthday',true)).'</td>';
            echo '</tr>';
        }

        echo '</table>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('danh_sach_sinh_vien','sm_student_shortcode');