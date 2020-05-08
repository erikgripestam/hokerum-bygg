<?php
/**
 * Template name: Kontaktformulär
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hökerum Bygg<?php wp_title('|', true, 'left'); ?></title>
    <?php wp_head(); ?>
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/main.css?v=1.0">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/iframe-resizer/3.5.15/iframeResizer.contentWindow.min.js"></script>
        <script type="text/javascript">
                window.iFrameResizer = {
                        readyCallback: function() {
                                parentIFrame.sendMessage({ type: 'new_page' });
                        }
                };
        </script>
        <style>
	#container {
		max-width: 900px;
	}

        @media screen and (max-width: 768px) {
        html,body {
                height: 100% !important;
                width: 100% !important;
                overflow: scroll !important;
                overflow-x: hidden !important;
        }
        }
        </style>
</head>
<body>
    <div id="container">
    
        <?php if (have_posts()): ?>

            <?php the_post(); ?>

            <h1><?php the_title(); ?></h1>

            <?php the_content(); ?>

        <?php endif; ?>

    </div>
    <?php wp_footer(); ?>

    <script type="text/javascript">
		jQuery(document).ready(function(){
			jQuery(document).on('gform_confirmation_loaded', function(event, formId){
				parentIFrame.sendMessage({ type: 'form_posted' });
			});
		})
    </script>
</body>
</html>
