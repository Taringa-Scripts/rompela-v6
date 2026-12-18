<?php
/**
 * Recaptcha V2 utils
 *
 * @author BR
 */

/**
 * Get recaptcha v2 response
 * 
 * @return string
 */
function get_recaptcha_v2_response() {
    return isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
}

/**
 * Verify recaptcha v2
 * 
 * @param string $response
 * @return boolean
 */
function verify_recaptcha_v2($response) {
    global $config;
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = array(
        'secret' => $config['recaptcha_privatekey'],
        'response' => $response
    );
    
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($curl);
    curl_close($curl);
    
    $result = json_decode($result, true);
    return isset($result['success']) ? $result['success'] : false;
}

/**
 * Verify recaptcha v2
 * 
 * @return boolean
 */
function is_recaptcha_v2_valid() {
    $response = get_recaptcha_v2_response();
    return verify_recaptcha_v2($response);
}

/**
 * Display recaptcha v2
 * 
 * @return void
 */
function display_recaptcha_v2() {
    global $config;
    echo '<div class="g-recaptcha" data-sitekey="' . $config['recaptcha_publickey'] . '" data-theme="light"></div>';
}

/**
 * Display recaptcha v2 script
 * 
 * @return void
 */
function display_recaptcha_v2_script() {
    echo '<script src="https://www.google.com/recaptcha/api.js?hl=es"></script>';
}