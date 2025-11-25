<?php
// Register Post Type: Products
function create_produtos_post_type() {
    $labels = array(
        'name'               => __( 'Produtos', 'trevofloors' ),
        'singular_name'      => __( 'Produto', 'trevofloors' ),
        'menu_name'          => __( 'Produtos', 'trevofloors' ),
        'name_admin_bar'     => __( 'Produtos', 'trevofloors' ),
        'add_new'            => __( 'Add New', 'trevofloors' ),
        'add_new_item'       => __( 'Add New Produto', 'trevofloors' ),
        'new_item'           => __( 'New Produto', 'trevofloors' ),
        'edit_item'          => __( 'Edit Produto', 'trevofloors' ),
        'view_item'          => __( 'View Produto', 'trevofloors' ),
        'all_items'          => __( 'All Produto', 'trevofloors' ),
        'search_items'       => __( 'Search Produtos', 'trevofloors' ),
        'parent_item_colon'  => __( 'Parent Produto:', 'trevofloors' ),
        'not_found'          => __( 'No produtos found.', 'trevofloors' ),
        'not_found_in_trash' => __( 'No produtos found in Trash.', 'trevofloors' ),
    );

    $args = array(
        'label'              => __( 'Produto', 'trevofloors' ),
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'product' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 11,
        'menu_icon'          => 'dashicons-admin-site-alt3',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => false,
    );

    register_post_type( 'products', $args );
}
add_action( 'init', 'create_produtos_post_type' );


// Register Custom Taxonomy: Product Category
function create_product_category_taxonomy() {
    $labels = array(
        'name'              => __( 'Gamas', 'trevofloors' ),
        'singular_name'     => __( 'Gama', 'trevofloors' ),
        'search_items'      => __( 'Search Gamas', 'trevofloors' ),
        'all_items'         => __( 'todos Gamas', 'trevofloors' ),
        'parent_item'       => __( 'Parent Gama', 'trevofloors' ),
        'parent_item_colon' => __( 'Parent Gama:', 'trevofloors' ),
        'edit_item'         => __( 'Edit Gama', 'trevofloors' ),
        'update_item'       => __( 'Update Gama', 'trevofloors' ),
        'add_new_item'      => __( 'Add New Gama', 'trevofloors' ),
        'new_item_name'     => __( 'New Gama Name', 'trevofloors' ),
        'menu_name'         => __( 'Produto Gamas', 'trevofloors' ),
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'product-category' ),
        'show_in_rest'      => true, // Enable REST API support
    );

    register_taxonomy( 'product_category', array( 'products'), $args );
}
add_action( 'init', 'create_product_category_taxonomy' );

// Register Post Type: Documentos
function create_document_post_type() {
    $labels = array(
        'name'               => __( 'Documentos', 'trevofloors' ),
        'singular_name'      => __( 'Documento', 'trevofloors' ),
        'menu_name'          => __( 'Documentos', 'trevofloors' ),
        'name_admin_bar'     => __( 'Documentos', 'trevofloors' ),
        'add_new'            => __( 'Add New', 'trevofloors' ),
        'add_new_item'       => __( 'Add New Documento', 'trevofloors' ),
        'new_item'           => __( 'New Documento', 'trevofloors' ),
        'edit_item'          => __( 'Edit Documento', 'trevofloors' ),
        'view_item'          => __( 'View Documento', 'trevofloors' ),
        'all_items'          => __( 'All Documentos', 'trevofloors' ),
        'search_items'       => __( 'Search Documentos', 'trevofloors' ),
        'parent_item_colon'  => __( 'Parent Documento:', 'trevofloors' ),
        'not_found'          => __( 'No Documentos found.', 'trevofloors' ),
        'not_found_in_trash' => __( 'No Documentos found in Trash.', 'trevofloors' ),
    );

    $args = array(
        'label'              => __( 'Documentos', 'trevofloors' ),
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'documento' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 11,
        'menu_icon'          => 'dashicons-media-document',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => false,
    );

    register_post_type( 'documentos', $args );
}
add_action( 'init', 'create_document_post_type' );

// Register Custom Taxonomy: Document Collection
function create_coleções_category_taxonomy() {
    $labels = array(
        'name'              => __( 'Coleções', 'trevofloors' ),
        'singular_name'     => __( 'Coleçõ', 'trevofloors' ),
        'search_items'      => __( 'Search Coleções', 'trevofloors' ),
        'all_items'         => __( 'todos Coleções', 'trevofloors' ),
        'parent_item'       => __( 'Parent Coleçõ', 'trevofloors' ),
        'parent_item_colon' => __( 'Parent Coleçõ:', 'trevofloors' ),
        'edit_item'         => __( 'Edit Coleçõ', 'trevofloors' ),
        'update_item'       => __( 'Update Coleçõ', 'trevofloors' ),
        'add_new_item'      => __( 'Add New Coleçõ', 'trevofloors' ),
        'new_item_name'     => __( 'New Gama Coleçõ', 'trevofloors' ),
        'menu_name'         => __( 'Documentos Coleções', 'trevofloors' ),
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'coleções' ),
        'show_in_rest'      => true, // Enable REST API support
    );

    register_taxonomy( 'coleções_category', array( 'documentos'), $args );
}
add_action( 'init', 'create_coleções_category_taxonomy' );

// Register Custom Taxonomy: Document Types
function create_tipos_category_taxonomy() {
    $labels = array(
        'name'              => __( 'Tipos de documentos', 'trevofloors' ),
        'singular_name'     => __( 'tipo', 'trevofloors' ),
        'search_items'      => __( 'Search Tipos', 'trevofloors' ),
        'all_items'         => __( 'todos Tipos', 'trevofloors' ),
        'parent_item'       => __( 'Parent Tipos', 'trevofloors' ),
        'parent_item_colon' => __( 'Parent Tipos:', 'trevofloors' ),
        'edit_item'         => __( 'Edit Tipos', 'trevofloors' ),
        'update_item'       => __( 'Update Tipos', 'trevofloors' ),
        'add_new_item'      => __( 'Add New Tipos', 'trevofloors' ),
        'new_item_name'     => __( 'New Gama Tipos', 'trevofloors' ),
        'menu_name'         => __( 'Tipos de documentos', 'trevofloors' ),
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'tipos-de-documentos' ),
        'show_in_rest'      => true, // Enable REST API support
    );

    register_taxonomy( 'tipos_category', array( 'documentos'), $args );
}
add_action( 'init', 'create_tipos_category_taxonomy' );