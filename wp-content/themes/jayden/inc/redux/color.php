<?php
if ( class_exists( 'ReduxFrameworkPlugin' ) ) {

    // Output Customize CSS
    function jayden_customize_css() {
        global $jayden_options;

        if ( isset($jayden_options['main_color_jayden']) ) {

            if ( $jayden_options['main_color_jayden'] == 1 ) {
                ?>
                <style>
                    :root {
                        --primary: #F3500F;
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 2 ) {
                ?>
                <style>
                    :root {
                        --primary: #0C652E;
                        --secondary: #8C932B;
                        --gradient1: radial-gradient(50% 50% at 50% 50%, #8C932B 0%, #0C652E 100%);
                        --gradient2: linear-gradient(144.12deg, #8C932B 14.68%, #0C652E 81.68%);
                        --gradient3: linear-gradient(136.55deg, #8C932B 5.49%, #0C652E 100%);
                        --gradient4: linear-gradient(213.44deg, #000000 43.78%, #0C652E 124.39%);
                        --gradient5: linear-gradient(150deg, #000000 29.69%, #8C932B 51.45%, #0C652E 82.71%);
                        --gradient6: linear-gradient(125.1deg, #232323 28.16%, #0C652E 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 3 ) {
                ?>
                <style>
                    :root {
                        --primary: #5704D3;
                        --secondary: #932B75;
                        --gradient1: radial-gradient(50% 50% at 50% 50%, #932B75 0%, #5704D3 100%);
                        --gradient2: linear-gradient(144.12deg, #932B75 14.68%, #5704D3 81.68%);
                        --gradient3: linear-gradient(136.55deg, #932B75 5.49%, #5704D3 100%);
                        --gradient4: linear-gradient(213.44deg, #000000 43.78%, #5704D3 124.39%);
                        --gradient5: linear-gradient(150deg, #000000 29.69%, #932B75 51.45%, #5704D3 82.71%);
                        --gradient6: linear-gradient(125.1deg, #232323 28.16%, #5704D3 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 4 ) {
                ?>
                <style>
                    :root {
                        --primary: #C854D5;
  --secondary: #2B4193;
  --gradient1: radial-gradient(50% 50% at 50% 50%, #2B4193 0%, #C854D5 100%);
  --gradient2: linear-gradient(144.12deg, #2B4193 14.68%, #C854D5 81.68%);
  --gradient3: linear-gradient(136.55deg, #2B4193 5.49%, #C854D5 100%);
  --gradient4: linear-gradient(213.44deg, #000000 43.78%, #C854D5 124.39%);
  --gradient5: linear-gradient(150deg, #000000 29.69%, #2B4193 51.45%, #C854D5 82.71%);
  --gradient6: linear-gradient(125.1deg, #232323 28.16%, #C854D5 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 5 ) {
                ?>
                <style>
                    :root {
                       --primary: #FFC744;
  --secondary: #932B3E;
  --gradient1: radial-gradient(50% 50% at 50% 50%, #932B3E 36.06%, #FFC744 100%);
  --gradient2: linear-gradient(144.12deg, #932B3E 14.68%, #FFC744 81.68%);
  --gradient3: linear-gradient(136.55deg, #932B3E 5.49%, #FFC744 100%);
  --gradient4: linear-gradient(213.44deg, #000000 43.78%, #FFC744 124.39%);
  --gradient5: linear-gradient(150deg, #000000 29.69%, #932B3E 51.45%, #FFC744 82.71%);
  --gradient6: linear-gradient(125.1deg, #232323 28.16%, #FFC744 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 6 ) {
                ?>
                <style>
                    :root {
                        --primary: #ECECEC;
  --secondary: #E87B5D;
  --gradient1: radial-gradient(50% 50% at 50% 50%, #E87B5D 36.06%, #ECECEC 100%);
  --gradient2: linear-gradient(144.12deg, #E87B5D 14.68%, #ECECEC 81.68%);
  --gradient3: linear-gradient(136.55deg, #E87B5D 5.49%, #ECECEC 100%);
  --gradient4: linear-gradient(213.44deg, #000000 43.78%, #ECECEC 124.39%);
  --gradient5: linear-gradient(150deg, #000000 29.69%, #E87B5D 51.45%, #ECECEC 82.71%);
  --gradient6: linear-gradient(125.1deg, #232323 28.16%, #ECECEC 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 7 ) {
                ?>
                <style>
                    :root {
                         --primary: #6F1800;
  --secondary: #6F1800;
  --gradient1: radial-gradient(50% 50% at 50% 50%, #6F1800 36.06%, #000000 100%);
  --gradient2: linear-gradient(144.12deg, #6F1800 14.68%, #000000 81.68%);
  --gradient3: linear-gradient(136.55deg, #6F1800 5.49%, #000000 100%);
  --gradient4: linear-gradient(213.44deg, #000000 43.78%, #000000 124.39%);
  --gradient5: linear-gradient(150deg, #000000 29.69%, #6F1800 51.45%, #000000 82.71%);
  --gradient6: linear-gradient(125.1deg, #232323 28.16%, #000000 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 8 ) {
                ?>
                <style>
                    :root {
                         --primary: #6F1800;
  --secondary: #6F1800;
  --gradient1: radial-gradient(50% 50% at 50% 50%, #6F1800 36.06%, #05062F 100%);
  --gradient2: linear-gradient(144.12deg, #6F1800 14.68%, #05062F 81.68%);
  --gradient3: linear-gradient(136.55deg, #6F1800 5.49%, #05062F 100%);
  --gradient4: linear-gradient(213.44deg, #000000 43.78%, #05062F 124.39%);
  --gradient5: linear-gradient(150deg, #000000 29.69%, #6F1800 51.45%, #05062F 82.71%);
  --gradient6: linear-gradient(125.1deg, #232323 28.16%, #05062F 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 9 ) {
                ?>
                <style>
                    :root {
                        --primary: #6F4600;
  --secondary: #6F4600;
  --gradient1: radial-gradient(50% 50% at 50% 50%, #6F4600 36.06%, #052C2F 100%);
  --gradient2: linear-gradient(144.12deg, #6F4600 14.68%, #052C2F 81.68%);
  --gradient3: linear-gradient(136.55deg, #6F4600 5.49%, #052C2F 100%);
  --gradient4: linear-gradient(213.44deg, #000000 43.78%, #052C2F 124.39%);
  --gradient5: linear-gradient(150deg, #000000 29.69%, #6F4600 51.45%, #052C2F 82.71%);
  --gradient6: linear-gradient(125.1deg, #232323 28.16%, #052C2F 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 10 ) {
                ?>
                <style>
                    :root {
                        --primary: #717171;
  --secondary: #717171;
  --gradient1: radial-gradient(50% 50% at 50% 50%, #717171 36.06%, #3D3D3D 100%);
  --gradient2: linear-gradient(144.12deg, #717171 14.68%, #3D3D3D 81.68%);
  --gradient3: linear-gradient(136.55deg, #717171 5.49%, #3D3D3D 100%);
  --gradient4: linear-gradient(213.44deg, #000000 43.78%, #3D3D3D 124.39%);
  --gradient5: linear-gradient(150deg, #000000 29.69%, #717171 51.45%, #3D3D3D 82.71%);
  --gradient6: linear-gradient(125.1deg, #232323 28.16%, #3D3D3D 120.37%);
                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

            if ( $jayden_options['main_color_jayden'] == 11 ) {
                ?>
                <style>
                    :root {
                        --primary: <?php echo esc_html($jayden_options['colorcode1']); ?>;
                        --secondary: <?php echo esc_html($jayden_options['colorcode2']); ?>;
                        --gradient1: radial-gradient(50% 50% at 50% 50%, <?php echo esc_html($jayden_options['color-gra1']['from']); ?> 0%, <?php echo esc_html($jayden_options['color-gra1']['to']); ?> 100%);

                        --gradient2: linear-gradient(144.12deg, <?php echo esc_html($jayden_options['color-gra2']['from']); ?> 14.68%, <?php echo esc_html($jayden_options['color-gra2']['to']); ?> 81.68%);

                        --gradient3: linear-gradient(136.55deg, <?php echo esc_html($jayden_options['color-gra3']['from']); ?> 5.49%, <?php echo esc_html($jayden_options['color-gra3']['to']); ?> 100%);

                        --gradient4: linear-gradient(213.44deg, <?php echo esc_html($jayden_options['color-gra4']['from']); ?> 43.78%, <?php echo esc_html($jayden_options['color-gra4']['to']); ?> 124.39%);

                        --gradient5: linear-gradient(150deg, <?php echo esc_html($jayden_options['color-gra5']['from']); ?> 29.69%, #8C932B 51.45%, <?php echo esc_html($jayden_options['color-gra5']['to']); ?> 82.71%);

                        --gradient6: linear-gradient(125.1deg, <?php echo esc_html($jayden_options['color-gra6']['from']); ?> 28.16%, <?php echo esc_html($jayden_options['color-gra6']['to']); ?> 120.37%);

                    }

                    .avatar-bg{
                      display: none;
                    }

                    .avatar-no-bg{
                      display: block !important;
                    }

                    .avatar-wrap {
                      background: var(--gradient1);
                    }

                    .section-services .services-wrap .heading .icon {
                      background: var(--gradient3);
                    }
                </style>
                <?php
            }

        }
    }

    add_action('wp_head', 'jayden_customize_css');
}
?>
