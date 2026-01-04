<?php
require "pal/vendor/autoload.php";
define('SITE_URL', 'https://www.ymhoart.com');
$paypal = new \PayPal\Rest\ApiContext(
    new \PayPal\Auth\OAuthTokenCredential(
        //测试sandbox
      // //clientID 我的测试
      //   'ASWLKToFQrVlg7J2ToRuW6lA9CJZYdrSaxe8gZNotTElQhsQ9sB08RrO1uVBWLIm6vfa1TQR3ukEUzWJ',
      //   //SecretID
      //   'EGw5JOfWwUXvSd9L5IpsC7LYU1ls3BK8n8GttBcLZl1pdUc9APsIHkW_noOHkwCUk4lU_lPblR8PXG43'

        //正式使用时D:\wamp2\www\paypaltest\vendor\paypal\rest-api-sdk-php\lib\PayPal\Core\PayPalConstants.php
        // 中 REST_SANDBOX_ENDPOINT、OPENID_REDIRECT_SANDBOX_URL 换成正式地址
        //  //clientID 鲁申请的
        // 'AXUhVk5YMbZBMM5QtvfUZeDT8R-FyMFwK5NUKZcQ6LqrIdhzo9t7Kr_KHd1j8JNUA3mg_60LWyQWEW4K',
        // //SecretID
        // 'EDNybmMDmnwaIW-t3y2ZcHssdWWKloBCT1cLS9HBhYogoOGdrmBoy8S4cY1cQNIHxT1TgWYoY7yoMU7q'

        //clientID zhijianliu
        'AbN45rqTW0zs-3ZDhazAwgtxO8xbEptGsvDpyKhabM-_ehBDi_1zvehWOs5IX9ZcwTzA5Vku6gcbMSIT',
        //SecretID
        'EA-m18sfH8GAvzQDnngCLpuN1JyKBDt-H3ZOjbIQx2FAXkBEagCu-Wnj3ptowIFBXFtM2klIipDA-rLn'
    )
);