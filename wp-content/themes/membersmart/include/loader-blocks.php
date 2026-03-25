<?php

function custom_block_categories($categories, $post) {
    return array_merge(
        $categories,
        array(
            array(
                'slug'  => 'custom',
                'title' => __('Custom blocks', 'gutenberg-blocks'),
            ),
        )
    );
}
add_filter('block_categories_all', 'custom_block_categories', 10, 2);

function register_acf_block_types() {
      acf_register_block_type(array(
        'name'              => 'accordion-block',
        'title'             => __('Accordion block'),
        'description'       => __('Accordion block'),
        'render_template'   => 'template-parts/blocks/accordion-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'achievements-block',
        'title'             => __('Block with achievements'),
        'description'       => __('Block with achievements'),
        'render_template'   => 'template-parts/blocks/achievements-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'block-with-video',
        'title'             => __('Block with video'),
        'description'       => __('Block with video'),
        'render_template'   => 'template-parts/blocks/block-with-video.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'contact-page-tiles',
        'title'             => __('Contact page tiles'),
        'description'       => __('Contact page tiles'),
        'render_template'   => 'template-parts/blocks/contact-page-tiles.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'download-file',
        'title'             => __('Download files block'),
        'description'       => __('Block for files download'),
        'render_template'   => 'template-parts/blocks/download-files-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'download-ebook-banner',
        'title'             => __('Download ebook banner'),
        'description'       => __('Download ebook banner with link'),
        'render_template'   => 'template-parts/blocks/download-ebook-banner-with-link.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'explore-membersmart-block',
        'title'             => __('Explore membersmart block'),
        'description'       => __('Block with image on the right'),
        'render_template'   => 'template-parts/blocks/explore-membersmart-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'ebook-tiles-block',
        'title'             => __('Ebook tile block'),
        'description'       => __('Ebook tile block'),
        'render_template'   => 'template-parts/blocks/ebook-tiles-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'homepage-hero-banner',
        'title'             => __('Homepage hero banner'),
        'description'       => __('Homepage hero banner'),
        'render_template'   => 'template-parts/blocks/homepage-hero-banner.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'have-some-questions',
        'title'             => __('Have some questions block'),
        'description'       => __('Have some questions block'),
        'render_template'   => 'template-parts/blocks/have-some-questions.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'internal-pages-hero-banner',
        'title'             => __('Internal page hero banner'),
        'description'       => __('Internal page hero banner'),
        'render_template'   => 'template-parts/blocks/internal-pages-hero-banner.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
          'name'              => 'lets-chat',
          'title'             => __('Let\'s Chat Block'),
          'description'       => __('A block for displaying a call-to-action chat section.', 'gutenberg-blocks'),
          'render_template'   => 'template-parts/blocks/lets-chat-block.php',
          'category'          => 'custom',
          'icon'              => 'cover-image',
          'keywords'          => array('chat', 'contact', 'button'),
          'supports'          => array(
              'align'  => array('wide'),
              'mode'   => 'edit',
              'anchor' => true
          ),
      ));
      acf_register_block_type(array(
        'name'              => 'membership-experience-tiles',
        'title'             => __('Membership experience tiles'),
        'description'       => __('List of membership experience tiles'),
        'render_template'   => 'template-parts/blocks/membership-experience.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'membersmart-pager-block',
        'title'             => __('Membersmart pager block'),
        'description'       => __('Membersmart pager block'),
        'render_template'   => 'template-parts/blocks/membersmart-pager-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'news-block',
        'title'             => __('News block'),
        'description'       => __('News block'),
        'render_template'   => 'template-parts/blocks/news-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'our-team-block',
        'title'             => __('Our team block'),
        'description'       => __('Our team block'),
        'render_template'   => 'template-parts/blocks/our-team-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'our-customers',
        'title'             => __('Our customers block'),
        'description'       => __('Block with our customers logo'),
        'render_template'   => 'template-parts/blocks/our-customers.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'personalized-demo-banner',
        'title'             => __('Personalized demo banner'),
        'description'       => __('Personalized demo banner'),
        'render_template'   => 'template-parts/blocks/personalized-demo-banner.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'tailored-benefits',
        'title'             => __('Tailored benefits'),
        'description'       => __('Tailored benefits'),
        'render_template'   => 'template-parts/blocks/tailored-benefits.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'right-tools-three-tiles',
        'title'             => __('Tools with three tiles'),
        'description'       => __('Tools with three tiles in a row'),
        'render_template'   => 'template-parts/blocks/right-tools-three-tiles.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'right-tools-four-tiles',
        'title'             => __('Tools with four tiles'),
        'description'       => __('Tools with four tiles in a row'),
        'render_template'   => 'template-parts/blocks/right-tools-four-tiles.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'remember-this-block',
        'title'             => __('Remember this block'),
        'description'       => __('Remember this block for content'),
        'render_template'   => 'template-parts/blocks/remember-this-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'recommended-article-block',
        'title'             => __('Recommended article block'),
        'description'       => __('Recommended article block'),
        'render_template'   => 'template-parts/blocks/recommended-article-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'success-quantified',
        'title'             => __('Success Quantified Block'),
        'description'       => __('Displays the "Your Success, Quantified" section'),
        'render_template'   => 'template-parts/blocks/success-quantified-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'single-image-block',
        'title'             => __('Single image block'),
        'description'       => __('Block for content for one image'),
        'render_template'   => 'template-parts/blocks/single-image-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'salesforce-partners-block',
        'title'             => __('Salesforce partners block'),
        'description'       => __('Salesforce partners block'),
        'render_template'   => 'template-parts/blocks/salesforce-partners-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'two-images-block',
        'title'             => __('Two images block'),
        'description'       => __('Block for content for two images'),
        'render_template'   => 'template-parts/blocks/two-images-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));
      acf_register_block_type(array(
        'name'              => 'quote-block',
        'title'             => __('Quote block'),
        'description'       => __('Quote block'),
        'render_template'   => 'template-parts/blocks/quote-block.php',
        'category'          => 'custom',
        'icon'              => 'cover-image',
        'keywords'          => array('chat', 'contact', 'button'),
        'supports'          => array(
            'align'  => array('wide'),
            'mode'   => 'edit',
            'anchor' => true
        ),
      ));

}
// Check if function exists and hook into setup.
if( function_exists('acf_register_block_type') ) {
  add_action('acf/init', 'register_acf_block_types');
}