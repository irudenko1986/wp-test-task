<?php
/**
 * Membersmart functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Membersmart
 */
 ?>
<?php

// Allow upload SVG images to Media
function allow_svg_uploads($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_uploads');

function fix_svg_rendering() {
    echo '<style type="text/css">
        .attachment-svg { width: 100%; height: auto; }
    </style>';
}
add_action('admin_head', 'fix_svg_rendering');


// Load styles
function ms_styles() {
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/style.css', array(), time());
    wp_enqueue_style('fancybox-style', get_template_directory_uri() . '/assets/css/fancybox.min.css', array(), time());

    wp_dequeue_style( 'classic-theme-styles' );
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-blocks-style' );
}
add_action('wp_enqueue_scripts', 'ms_styles');

// Load scripts
function ms_scripts() {
    wp_enqueue_script('all-script', get_template_directory_uri() . '/assets/js/all.js', array(), time(), true);
    wp_enqueue_script('hamburger-script', get_template_directory_uri() . '/assets/js/hamburger.js', array(), time(), true);
    wp_enqueue_script('fancybox', get_template_directory_uri() . '/assets/js/fancybox.js', array(), time(), true);

    if (is_single()) {
		wp_enqueue_script('validate', get_template_directory_uri() . '/assets/js/jquery.validate.min.js', array(), time(), true);
	}

}
add_action('wp_enqueue_scripts', 'ms_scripts');

// Theme Options
add_theme_support('menus');

// Menus
register_nav_menus(
    array(
        'header-menu' => esc_html__('Header', 'ms'),
        'footer-menu' => esc_html__('Footer menu', 'ms'),
    )
);

// Gutenberg Blocks Loader
require get_template_directory() . '/include/loader-blocks.php';

// Image support for posts
function theme_setup() {
    add_theme_support('post-thumbnails'); 
    add_image_size('blog-list-image', 400, 250, true);
    add_image_size('blog-single-image', 800, 500, true);
}
add_action('after_setup_theme', 'theme_setup');

// Function for custom pagination for posts
function custom_pagination() {
    global $wp_query;
    
    $big = 999999999;
    $pages = paginate_links([
        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'    => '?paged=%#%',
        'current'   => max(1, get_query_var('paged')),
        'total'     => $wp_query->max_num_pages,
        'mid_size'  => 2, 
        'end_size'  => 1,
        'prev_text' => '←',
        'next_text' => '→',
        'type'      => 'array'
    ]);

    if (is_array($pages)) {
        echo '<ul class="pagination-list">';
        foreach ($pages as $page) {
            echo "<li>$page</li>";
        }
        echo '</ul>';
    }
}

// Add Custom Post types - BLOG
function register_custom_post_type_blog() {

    $args = array(
        'labels'             => array(
            'name'          =>  'Blog',
            'singuler_name' =>  'Blog',
        ),
        'hierarchical'      =>  false,
        'public'            => true,
        'has_archive'       => true, 
        'menu_icon'         => 'dashicons-welcome-write-blog',
        'rewrite'           => array(
            'slug'       => 'blog',
            'with_front' => false
        ),
        'show_in_rest'      => true,
        'supports'          => array('title', 'editor', 'thumbnail'),
    );

    register_post_type('blog', $args);
}
add_action('init', 'register_custom_post_type_blog');

// Add Custom Post Type - CASES
function register_custom_post_type_cases() {

    $args = array(
        'labels'             => array(
            'name'          => 'Cases',
            'singular_name' => 'Case',
        ),
        'hierarchical'      => false,
        'public'            => true,
        'has_archive'       => true, 
        'menu_icon'         => 'dashicons-portfolio',
        'rewrite'           => array(
            'slug'       => 'cases',
            'with_front' => false
        ),
        'show_in_rest'      => true,
        'supports'          => array('title', 'editor', 'thumbnail'),
    );

    register_post_type('cases', $args);
}
add_action('init', 'register_custom_post_type_cases');











// Add Blocks
function membership_experience_shortcode() {
    ob_start();
    get_template_part('template-parts/blocks/membership-experience');
    return ob_get_clean();
}
add_shortcode('membership_experience_tiles', 'membership_experience_shortcode');


// for cf-7
add_filter('wpcf7_form_elements', function ($content) {
    $content = do_shortcode($content);
    return $content;
});


// Custom validation for Contact Form 7
function validateDomain($email) {
    $notalloweddomains = array(
        'mail.ru',
        'mail.ua',
        'gmail.com',
        'yandex.ru',
        'mailfence.com',
        'fastmail.com',
        'tutanota.com',
        'tutanota.de',
        'tutamail.com',
        'tuta.io',
        'keemail.me',
        'proton.me',
        'protonmail.com',
        'posteo.net',
        'mailbox.org',
        'zohomail.eu',
        'ukr.net',
        'meta.ua',
        'online.ua',
        'bigmir.net',
        'i.ua',
        'yahoo.com',
        'mailfence.com',
        'aol.com',
		'hotmail.com',
		'outlook.com'
    );

	$email_invalid = false;
    $domain = explode('@', $email)[1];

	foreach ($notalloweddomains as $domain_name)
	{
		if (strpos($domain, $domain_name) !== false)
		{
			$email_invalid = true;
			break;
		}
	}

    return $email_invalid;
}


function validateRuDomain ($email)
{

	$email_invalid = false;
	$domain = explode('@', $email)[1];

	if (strpos($domain, '.ru') !== false)
	{
		$email_invalid = true;
	}


	return $email_invalid;
}

add_filter('wpcf7_validate_email*', function ($result, $tag) {
	if ('user-email' == $tag->name) {
		$your_email = isset($_POST['user-email']) ? trim($_POST['user-email']) : '';

		if (validateDomain($your_email)) {
			$result->invalidate($tag, "Please use your business email");
		}
	}

	if ('your-email' == $tag->name) {
		$your_email = isset($_POST['your-email']) ? trim($_POST['your-email']) : '';

		if (validateRuDomain($your_email)) {
			$result->invalidate($tag, "Russian emails not allowed");
		}
	}

	return $result;
}, 20, 2);


add_filter('wpcf7_validate_text*', 'custom_name_validation_filter', 20, 2);
function custom_name_validation_filter($result, $tag)
{
	$pattern_name = '/[0-9]/';
	if ('your-first-name' == $tag->name) {
		$your_first_name = isset($_POST['your-first-name']) ? trim($_POST['your-first-name']) : '';
		if (strlen($your_first_name) <= 3) {
			$result->invalidate($tag, "Must be more than 3 characters");
		} else if (preg_match($pattern_name, $your_first_name)) {
			$result->invalidate($tag, "Must be only letters");
		}
	}
	return $result;
}
// end of Custom validation for Contact Form 7

function integrationSalesForce ($params, $url) {
    $data = $params;

    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, false);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    $response = curl_exec($curl);
    curl_close($curl);

	return json_decode($response, true);
}

add_action('wpcf7_mail_sent', function ($contact_form) {
    $form_id = $contact_form->id();
    $submission = \WPCF7_Submission::get_instance();

    if ($submission) {
        $posted_data = $submission->get_posted_data();

        if ($form_id == 215) {
            $params = [
                'oid'         => '00D58000000diaL',
                'action'      => 'contact_form',
                'lead_source' => 'Membersmart Website',
                'campaign_ID' => '7014I000000lzPqQAI',
                '00N4I00000EASVZ' => 'Contact Sales Form',
                'first_name'  => $submission->get_posted_data('user-name'),
                'last_name'   => $submission->get_posted_data('user-lastname'),
                'title'       => $submission->get_posted_data('user-job'),
                'email'       => $submission->get_posted_data('user-email'),
                'mobile'      => $submission->get_posted_data('user-phone'),
                '00N4I00000EASVV' => str_replace("\'", "'", $submission->get_posted_data('user-message')),
                'industry'    => is_array($submission->get_posted_data('user-industry')) ? implode(', ', $submission->get_posted_data('user-industry')) : $submission->get_posted_data('user-industry'),
                'company'     => $submission->get_posted_data('user-company'),
            ];

            $response = integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8');
        }
        elseif ($form_id == 371) {
            $params = [
                'oid'         => '00D58000000diaL',
                'action'      => 'contact_form',
                'lead_source' => 'Membersmart Website',
                'campaign_ID' => '7014I000000lzPqQAI',
                '00N4I00000EASVZ' => 'Personalized Demo Form',
                'first_name'  => $submission->get_posted_data('user-name'),
                'last_name'   => $submission->get_posted_data('user-lastname'),
                'title'       => $submission->get_posted_data('user-job'),
                'email'       => $submission->get_posted_data('user-email'),
                'mobile'      => $submission->get_posted_data('user-phone'),
                'industry'    => is_array($submission->get_posted_data('user-industry')) ? implode(', ', $submission->get_posted_data('user-industry')) : $submission->get_posted_data('user-industry'),
                'company'     => $submission->get_posted_data('user-company'),
            ];

            $response = integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8');
        }
        elseif ($form_id == 226) {
            $params = [
                'orgid'       => '00D58000000diaL',
                'action'      => 'contact_form',
                'recordType'  => '0124I000000shaDQAQ',
                'name'   => $submission->get_posted_data('user-name'),
                'company'     => $submission->get_posted_data('user-company'),
                'email'       => $submission->get_posted_data('user-email'),
                '00N4I00000EASVA'    => $submission->get_posted_data('user-orgid'),
				'priority'    => $submission->get_posted_data('user-priority')[0],
				'type'        => $submission->get_posted_data('user-type')[0],
                'description' => $submission->get_posted_data('user-description'),
                'subject'     => $submission->get_posted_data('user-subject'),
            ];

            $response = integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToCase?encoding=UTF-8');

        }
        elseif ($form_id == 584) {
            $params = [
                'oid'         => '00D58000000diaL',
                'action'      => 'contact_form',
                'lead_source' => 'Membersmart Website',
                'campaign_ID' => '7014I000000lzPqQAI',
                '00N4I00000EASVZ' => 'FAQ Contact Form',
                'first_name'  => $submission->get_posted_data('user-name'),
                'last_name'   => $submission->get_posted_data('user-lastname'),
                'title'       => $submission->get_posted_data('user-job'),
                'email'       => $submission->get_posted_data('user-email'),
                'company'     => $submission->get_posted_data('user-company'),
                '00N4I00000EASVV' => str_replace("\'", "'", $submission->get_posted_data('user-message')),
            ];

            $response = integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8');
        }
        // PAGER AC MemberSmart Form
        elseif ($form_id == 621) {
            $params = [
                'oid'         => '00D58000000diaL',
                'action'      => 'contact_form',
                'lead_source' => 'Membersmart Website',
                'campaign_ID' => '7014I000000lzPqQAI',
                '00N4I00000EASVZ' => 'Download Pager Form',
                'first_name'  => $submission->get_posted_data('user-name'),
                'last_name'   => $submission->get_posted_data('user-lastname'),
                'email'       => $submission->get_posted_data('user-email'),
            ];

            $response = integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8');

            $email = $posted_data['user-email'];

            if (!empty($email)) {
                $upload_dir = wp_upload_dir();
                $pdf_file_path = $upload_dir['basedir'] . '/2025/05/AC-MemberSmart.pdf';

                if (file_exists($pdf_file_path)) {
                    $subject = 'Thanks for your interest in AC MemberSmart!';
                    $message = '
						<html>
						<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4;">
							<div style="display: none; font-size: 1px; color: #f4f4f4; line-height: 1px; max-height: 0; max-width: 0; opacity: 0; overflow: hidden;">
								Your PDF product pager is attached to this email.
							</div>
							
							<!-- Header with link -->
							<div style="margin: 0 auto; padding: 0; max-width: 600px; text-align: center;">
								<a href="https://membersmart.ai" style="text-decoration: none;" target="_blank">
									<img
										src="https://membersmart.ai/wp-content/uploads/2025/05/MS-Email-banner-header.png"
										style="width: 100%; max-width: 600px; border: none; display: block;"
									/>
								</a>
							</div>
							
							<!-- Content -->
							<div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e1e1e1;">
								<div style="padding: 20px;">
									<h1 style="font-size: 24px; font-weight: bold; text-align: center;">Your PDF Copy is Here!</h1>
									<p style="font-size: 16px; color: #333;">
										Thanks for downloading the AC MemberSmart product pager! We’re excited to share how our membership management solution can help streamline renewals, boost engagement, and make managing your community easier — all within Salesforce.
									</p>
									
									<p style="font-size: 16px; color: #333;">
										You’ll find the product pager attached to this email. If you have any questions or would like a quick walkthrough, we’d be happy to help — just reply to this email or <a href="https://membersmart.ai/contact/" style="color: #0073e6; text-decoration: none;" target="_blank">book a short call here</a>.
									</p>
									<p style="font-size: 16px; color: #333;">
										Looking forward to connecting!
									</p>
									<p style="font-size: 16px; color: #333; margin-top: 20px;">Best regards,<br />The Advanced Communities Team</p>
								</div>
							</div>
							
							<!-- Footer with link -->
							<div style="margin: 0 auto; padding: 0; max-width: 600px; text-align: center;">
								<a href="https://membersmart.ai" style="text-decoration: none;" target="_blank">
									<img
										src="https://membersmart.ai/wp-content/uploads/2025/05/MS-Email-Footer.png"
										alt="MS Footer"
										style="width: 100%; max-width: 600px; border: none; display: block;"
									/>
								</a>
							</div>
						</body>
					</html>	
					';
                    $headers = [
                        'From: Advanced Communities',
                        'Content-Type: text/html; charset=UTF-8',
                    ];

                    $attachments = [$pdf_file_path];

                    wp_mail($email, $subject, $message, $headers, $attachments);
                } else {
                    error_log('PDF file not found at ' . $pdf_file_path);
                }
            }
        }
        elseif ($form_id == 672) {
            $params = [
                'oid'         => '00D58000000diaL',
                'action'      => 'contact_form',
                'lead_source' => 'Membersmart Website',
                'campaign_ID' => '7014I000000lzPqQAI',
                '00N4I00000EASVZ' => 'Lets Chat Footer Form',
                'first_name'  => $submission->get_posted_data('user-name'),
                'last_name'   => $submission->get_posted_data('user-lastname'),
                'title'       => $submission->get_posted_data('user-job'),
                'email'       => $submission->get_posted_data('user-email'),
                'mobile'      => $submission->get_posted_data('user-phone'),
                '00N4I00000EASVV' => str_replace("\'", "'", $submission->get_posted_data('user-message')),
                'industry'    => is_array($submission->get_posted_data('user-industry')) ? implode(', ', $submission->get_posted_data('user-industry')) : $submission->get_posted_data('user-industry'),
                'company'     => $submission->get_posted_data('user-company'),
            ];

            $response = integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8');
        }
        // Ebook - Alternative Sources of Revenue for Associations
        elseif ($form_id == 624 || $form_id == 1036) {
            $params = [
                'oid'         => '00D58000000diaL',
                'action'      => 'contact_form',
                'lead_source' => 'Membersmart Website',
                'campaign_ID' => '7014I000000lzPqQAI',
                '00N4I00000EASVZ' => 'Ebook: Alternative Sources of Revenue for Associations',
                'first_name'  => $submission->get_posted_data('user-name'),
                'last_name'   => $submission->get_posted_data('user-lastname'),
                'email'       => $submission->get_posted_data('user-email'),
            ];

            $response = integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8');

            $email = $posted_data['user-email'];

            if (!empty($email)) {
                $upload_dir = wp_upload_dir();
                $pdf_file_path = $upload_dir['basedir'] . '/2025/05/Alternative-Sources-of-Revenue-for-Associations.pdf';

                if (file_exists($pdf_file_path)) {
                    $subject = 'Ebook: Alternative Sources of Revenue for Associations';
                    $message = '
						<html>
						<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4;">
							
							<!-- Header with link -->
							<div style="margin: 0 auto; padding: 0; max-width: 600px; text-align: center;">
								<a href="https://membersmart.ai/" style="text-decoration: none;" target="_blank">
									<img
										src="https://membersmart.ai/wp-content/uploads/2025/05/MS-Email-banner-header.png"
										style="width: 100%; max-width: 600px; border: none; display: block;"
									/>
								</a>
							</div>
							
							<!-- Content -->
							<div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e1e1e1;">
								<div style="padding: 20px;">
									<h1 style="font-size: 24px; font-weight: bold; text-align: center;">Your ebook is here!</h1>
									<p style="font-size: 16px; color: #333;">
										Thank you for signing up to receive our free ebook on establishing alternative income streams for associations! We’re excited to share it with you.
									</p>
									<p style="font-size: 16px; color: #333;">
										Please find the ebook attached to this email. You can easily download it to your device and explore innovative avenues beyond traditional revenue sources, such as membership dues, to open up new income-generating opportunities for your association.
									</p>
									<p style="font-size: 16px; color: #333;">
										Feel free to save it for easy access anytime, anywhere.
									</p>
									<p style="font-size: 16px; color: #333;">
										If you have any questions or need further assistance, please don’t hesitate to <a href="https://membersmart.ai/contact/" style="color: #0073e6; text-decoration: none;" target="_blank">reach out</a>. We’re here to support you every step of the way.
									</p>
									<p style="font-size: 16px; color: #333; margin-top: 20px;">Best regards,<br />Advanced Communities Team</p>
								</div>
							</div>
							
							<!-- Footer with link -->
							<div style="margin: 0 auto; padding: 0; max-width: 600px; text-align: center;">
								<a href="https://membersmart.ai/" style="text-decoration: none;" target="_blank">
									<img
										src="https://membersmart.ai/wp-content/uploads/2025/05/MS-Email-Footer.png"
										alt="Advanced Communities Footer"
										style="width: 100%; max-width: 600px; border: none; display: block;"
									/>
								</a>
							</div>
						</body>
					</html>	
					';
                    $headers = [
                        'From: Advanced Communities',
                        'Content-Type: text/html; charset=UTF-8',
                    ];

                    $attachments = [$pdf_file_path];

                    wp_mail($email, $subject, $message, $headers, $attachments);
                } else {
                    error_log('PDF file not found at ' . $pdf_file_path);
                }
            }
		}
        // Smarter Member Engagement: How Associations Win with AI + Salesforce
        elseif ($form_id == 954 || $form_id == 1035) {
			$params = [
				'oid'         => '00D58000000diaL',
				'action'      => 'contact_form',
				'lead_source' => 'Membersmart Website',
				'00N4I00000EASVZ' => 'Ebook: Smarter Member Engagement: How Associations Win with AI + Salesforce',
				'first_name'  => $submission->get_posted_data('user-name'),
				'email'       => $submission->get_posted_data('user-email'),
			];
			
			integrationSalesForce($params, 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8');

            $email = $posted_data['user-email'];

            if (!empty($email)) {
                $upload_dir = wp_upload_dir();
                $pdf_file_path = $upload_dir['basedir'] . '/2025/05/Smarter-Member-Engagement-How-Associations-Win-with-AI-Salesforce.pdf';

                if (file_exists($pdf_file_path)) {
                    $subject = 'Ebook: Smarter Member Engagement: How Associations Win with AI + Salesforce';
                    $message = '
						<html>
						<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4;">
						
							<!-- Header with link -->
							<div style="margin: 0 auto; padding: 0; max-width: 600px; text-align: center;">
								<a href="https://membersmart.ai/" style="text-decoration: none;" target="_blank">
									<img
										src="https://membersmart.ai/wp-content/uploads/2025/05/MS-Email-banner-header.png"
										style="width: 100%; max-width: 600px; border: none; display: block;"
									/>
								</a>
							</div>
							
							<!-- Content -->
							<div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e1e1e1;">
								<div style="padding: 20px;">
									<h1 style="font-size: 24px; font-weight: bold; text-align: center;">Your ebook is here!</h1>
									<p style="font-size: 16px; color: #333;">
                                        Thanks for signing up to receive our free eBook:</br>
                                        <b>"Smarter Member Engagement: How Associations Win with AI + Salesforce"</b>
									</p>
									<p style="font-size: 16px; color: #333;">
                                        It’s attached to this email — ready for you to download and dive into.
									</p>
                                    <p style="font-size: 16px; color: #333;">
                                        Inside, you’ll find practical insights, real-life use cases, and tips on how associations are already using AI inside Salesforce to improve member engagement, deflect support tickets, and simplify admin tasks.
									</p>
									<p style="font-size: 16px; color: #333;">
                                        Feel free to save it and come back to it anytime.
									</p>
									<p style="font-size: 16px; color: #333;">
                                        And if you have any questions about how to get started with AI in your own Salesforce portal, please don’t hesitate to <a href="https://membersmart.ai/contact/" style="color: #0073e6; text-decoration: none;" target="_blank">reach out</a> — we’re always happy to help.
									</p>
									<p style="font-size: 16px; color: #333; margin-top: 20px;">Warm regards,<br />
                                        <b>The Advanced Communities Team</b>
                                    </p>
								</div>
							</div>
							
							<!-- Footer with link -->
							<div style="margin: 0 auto; padding: 0; max-width: 600px; text-align: center;">
								<a href="https://membersmart.ai/" style="text-decoration: none;" target="_blank">
									<img
										src="https://membersmart.ai/wp-content/uploads/2025/05/MS-Email-Footer.png"
										alt="Advanced Communities Footer"
										style="width: 100%; max-width: 600px; border: none; display: block;"
									/>
								</a>
							</div>
						</body>
					</html>';
                    $headers = [
                        'From: Advanced Communities',
                        'Content-Type: text/html; charset=UTF-8',
                    ];

                    $attachments = [$pdf_file_path];

                    wp_mail($email, $subject, $message, $headers, $attachments);
                } else {
                    error_log('PDF file not found at ' . $pdf_file_path);
                }
            }
		}
    }
});

// Function for sticky banner
add_action('wp_footer', 'add_side_banner');
function add_side_banner() {
    ?>
    <script>
        if (sessionStorage.getItem('sideBannerClosed')) {
            document.write('<style>#side-banner { display: none !important; }</style>');
        }
    </script>

    <div class="side-banner" id="side-banner">
        <button class="close-banner-btn" aria-label="Close banner">&times;</button>
        <a href="https://calendly.com/d/2sz-s2q-t58/meet-with-ac-at-the-asae-annual-meeting?month=2025-08" target="_blank" rel="noopener">
            <img src="https://membersmart.ai/wp-content/uploads/2025/06/ASAE-banner-5.png" alt="side-banner" />
        </a>
    </div>
    <?php
}

