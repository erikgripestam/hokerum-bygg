<?php 
/*
 * Template name: Kontaktformulär (Gravity Forms)
 */

get_header(); ?>
	<style>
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
	<section class="page-content">

		<?php the_post(); the_content(); ?>
	
	</section>

    <script type="text/javascript">
		jQuery(document).ready(function(){
			jQuery(document).on('gform_confirmation_loaded', function(event, formId){
				parentIFrame.sendMessage({ type: 'form_posted' });
			});
		})
    </script>

<?php get_footer(); ?>
