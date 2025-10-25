<?php

function mel_setup_theme(){

    register_nav_menu('primary', __('Primary Menu', 'meliodus'));
    register_nav_menu('secondary', __('Secondary Menu', 'meliodus'));
}