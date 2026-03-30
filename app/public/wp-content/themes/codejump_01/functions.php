<?php
/**
 * テーマのセットアップ
 */
function my_practice_theme_setup() {
    // タイトルタグ（<title>）の自動生成
    add_theme_support('title-tag');
    // カスタムロゴ機能
    add_theme_support('custom-logo');
    // アイキャッチ画像
    add_theme_support('post-thumbnails');

    // メニューの登録
    register_nav_menus(array(
        'main-menu' => 'メインナビゲーション',
    ));
}
add_action('after_setup_theme', 'my_practice_theme_setup');

/**
 * CSSファイルの読み込み
 */
function my_practice_theme_scripts() {
    // style.css の読み込み
    wp_enqueue_style('main-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'my_practice_theme_scripts');
add_theme_support('custom-header');
