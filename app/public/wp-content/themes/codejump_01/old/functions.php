<?php
function my_theme_setup() {
    // ロゴ機能を有効化
    add_theme_support('custom-logo');
    // タイトルタグを自動生成
    add_theme_support('title-tag');
    
    // 【追記】カスタムメニュー機能を有効化
    register_nav_menus( array(
        'main-menu' => 'Main Menu',
    ) );
}
add_action('after_setup_theme', 'my_theme_setup');

// (以下の wp_enqueue_scripts の記述はそのまま残してください)