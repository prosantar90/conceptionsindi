<?php

function mel_admin_enqueue(){

    /* Registering css files */
    
        /* Admin panel css */
        wp_register_style('mel_admincss', MEL_URI . '/admin/assets/css/style.css');


    /* load css files */

        wp_enqueue_style('mel_admincss');

}