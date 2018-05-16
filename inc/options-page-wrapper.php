<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
?>

<div class="wrap">
    <div id="poststuff">
        <!--main heading-->
        <h1 style="margin-bottom: 20px;"><i style="color: #4a8af4;" class="fa fa-google" aria-hidden="true"></i> <?php _e('WP Google My Business Auto Publish', 'wp-google-my-business-auto-publish' ); ?><div style="display: inline-block; margin-left: 10px; margin-top: -2px; position: absolute;">
                    <form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
                        <input type="hidden" name="cmd" value="_s-xclick">
                        <input type="hidden" name="hosted_button_id" value="DA6P5SK9DYTU6">
                        <input type="image" src="https://www.paypalobjects.com/en_AU/i/btn/btn_donate_LG.gif" border="0" name="submit" alt="PayPal – The safer, easier way to pay online!">
                        <img alt="" border="0" src="https://www.paypalobjects.com/en_AU/i/scr/pixel.gif" width="1" height="1">
                    </form>
                </div></h1>
        
        <!--notice message--> 
        
        
        <?php
        
        //get options
        $options = get_option( 'wp_google_my_business_auto_publish_settings' );
        
        if( !isset($options['wp_google_my_business_auto_publish_dismiss_welcome_message']) || $options['wp_google_my_business_auto_publish_dismiss_welcome_message'] != wp_google_my_business_auto_publish_get_version() ){
 
            
        ?>
        
        <div id="google-my-business-message" data-version="<?php echo wp_google_my_business_auto_publish_get_version(); ?>" data-dismissible="disable-done-notice-forever" class="notice notice-warning is-dismissible">
        <p><h3>A Message from the Developer</h3><p>Hi there! Thanks for using my plugin, if you like it please <a href="https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=VGVE97KF74FVN" target="_blank">donate</a> as your donation will enable me to continue developing and improving the plugin and you can also rate the plugin <a href="https://wordpress.org/support/plugin/wp-google-my-business-auto-publish/reviews/?rate=5#new-post" target="_blank"><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i></a>'s. If the plugin doesn't work you should take a few big breaths and write on the <a target="_blank" href="https://wordpress.org/support/plugin/wp-google-my-business-auto-publish">forum</a> for the plugin.</p>
            
            <p>Also do you need to share posts, pages and custom post types to LinkedIn? Check out our sister plugin <a href="https://wordpress.org/plugins/wp-linkedin-auto-publish/">WP LinkedIn Auto Publish</a>. It's free and works the exact same way this plugin does!</p>    
            
        </div>
        
        <?php } ?>
        
        <!--notice message-->
        <?php 
        
        $accessToken = wp_google_my_business_auto_publish_get_access_token();
        
        
        $pluginSettings = get_option('wp_google_my_business_auto_publish_settings');
        $locationSelection = $pluginSettings['wp_google_my_business_auto_publish_location_selection'];
        $accountSelection = $pluginSettings['wp_google_my_business_auto_publish_account_selection'];
        
            
        if(strlen($locationSelection) > 0 && strlen($accountSelection) > 0 && $accessToken !== 'ERROR'){
        
        ?>
        
        
        <div data-dismissible="disable-done-notice-forever" class="notice notice-success is-dismissible">
        <p><h3><?php  _e('Current Authentication Status', 'wp-google-my-business-auto-publish' ); ?></h3><p><?php  _e('You are currently authenticated and you have selected an account and location to share to.', 'wp-google-my-business-auto-publish' ); ?></p>       
        </div>
        
        <?php } elseif(( strlen($locationSelection) < 1 || strlen($accountSelection) < 1) && $accessToken !== 'ERROR') { ?>  
        
        <div data-dismissible="disable-done-notice-forever" class="notice notice-warning is-dismissible">
        <p><h3><?php  _e('Current Authentication Status', 'wp-google-my-business-auto-publish' ); ?></h3><p><?php  _e('You are currently authenticated but you have not selected both an <a class="open-tab" href="#googleAccountSelect">Account Select</a> and/or <a class="open-tab" href="#googleLocationSelect">Location Select</a> yet.', 'wp-google-my-business-auto-publish' ); ?></p>       
        </div>
        
        <?php } else { ?>  
        
        <div data-dismissible="disable-done-notice-forever" class="notice notice-error is-dismissible">
        <p><h3><?php  _e('Current Authentication Status', 'wp-google-my-business-auto-publish' ); ?></h3><p><?php  _e('You are not currently authenticated please go to the <a class="open-tab" href="#googleConnect">Connect</a> tab.', 'wp-google-my-business-auto-publish' ); ?></p>       
        </div>
        
        <?php } ?> 


        <!--start form-->
        <form id='google_my_business_auto_publish_settings_form' action='options.php' method='post'>
            <!--start tabs-->
            <div id="tabs" class="nav-tab-wrapper"> 
                <ul class="tab-titles">
                    <li><a class="nav-tab" href="#googleConnect"><i class="fa fa-lock" aria-hidden="true"></i> <?php _e('Connect', 'wp-google-my-business-auto-publish' ); ?></a></li>
                    
                    <li><a class="nav-tab" href="#googleAccountSelect"><i class="fa fa-user-circle-o" aria-hidden="true"></i> <?php _e('Account Select', 'wp-google-my-business-auto-publish' ); ?></a></li>
                    
                    <li><a class="nav-tab" href="#googleLocationSelect"><i class="fa fa-map-marker" aria-hidden="true"></i> <?php _e('Location Select', 'wp-google-my-business-auto-publish' ); ?></a></li>
                    
                    <li><a class="nav-tab" href="#googleBusinessSharingOptionsPage"><i class="fa fa-share-alt" aria-hidden="true"></i> <?php  _e('Sharing Options', 'wp-google-my-business-auto-publish' ); ?></a></li>
                    
                    <li><a class="nav-tab" href="#googleBusinessAdditionalOptionsPage"><i class="fa fa-cogs" aria-hidden="true"></i> <?php  _e('Additional Options', 'wp-google-my-business-auto-publish' ); ?></a></li>
                    
                    
                    <li><a class="nav-tab" href="#googleBusinessPostNow"><i class="fa fa-paper-plane" aria-hidden="true"></i> <?php  _e('Post Now', 'wp-google-my-business-auto-publish' ); ?></a></li>
                    
                    
                    <li><a class="nav-tab" href="#googleBusinessManagePosts"><i class="fa fa-thumb-tack" aria-hidden="true"></i> <?php  _e('Manage Posts', 'wp-google-my-business-auto-publish' ); ?></a></li>
                    
                    
                    <li><a class="nav-tab" href="#googleBusinessHelpPage"><i class="fa fa-question" aria-hidden="true"></i> <?php _e('Help', 'wp-google-my-business-auto-publish' ); ?></a></li>

                    
                </ul>

                <!--add settings pages-->
                <?php 

                wp_google_my_business_auto_publish_tab_content('googleConnect'); 
                
                wp_google_my_business_auto_publish_tab_content('googleAccountSelect');
                
                wp_google_my_business_auto_publish_tab_content('googleLocationSelect');

                wp_google_my_business_auto_publish_tab_content('googleBusinessSharingOptionsPage');

                wp_google_my_business_auto_publish_tab_content('googleBusinessAdditionalOptionsPage');
                
                wp_google_my_business_auto_publish_tab_content('googleBusinessPostNow');
                
                wp_google_my_business_auto_publish_tab_content('googleBusinessManagePosts');

                wp_google_my_business_auto_publish_tab_content('googleBusinessHelpPage');

                ?>

            </div> <!--end tabs div-->     
        </form>
        <!--ad-->
        <a id="custom-development" target="_blank" href="https://northernbeacheswebsites.com.au/contact/">
            <div style="width: 100%; background-color: white; margin-bottom: 20px;">
                <div style="padding: 0px 25px; text-align: center;">
                    <img style="vertical-align: middle; max-width: 100%; height: auto;" src="<?php echo plugins_url( '/images/custom-development.jpg', __FILE__ ); ?>">
                </div>
            </div>
        </a>
    </div>
</div>