<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


/* ------------------------------ Student Code Start --------------------------------- */

 Route::group([ 'middleware' => ['guest_front', 'web_mid'] ], function () {
     
     
     Route::get('/', 'HomeController@index');
     
     Route::get('signup', 'SignupController@signupPage');
     Route::post('registerSave', 'SignupController@registerStore');
     
     Route::any('Login','UserController@Login');
     Route::any('login','UserController@Login');
     
     /* Contact Code Start */
     
     Route::any('contact','ContactController@contactPage');
     Route::any('contactSave','ContactController@contactStore');
     
     /* Contact Code End */
     
     /* Free Trial Code Start */
     
     Route::any('freeTrial','FreeTrialController@freeTrialPage');
     
     /* Free Trial Code End */
     
     /* Free Trial Code Start */
     
     Route::any('vCardFeatures','VCardFeatureController@vCardFeaturesPage');
     
     /* Free Trial Code End */
     
     /* View Visitor Card Code Start */
     
      Route::any('visitingCard/{visitor_id}','VisitingCardController@visitingCardPage');
       Route::post('visitingCardshare','VisitingCardController@visitingCardshare');
     
     /* View Visitor Card Code End */
     
     
     /* Sample Card Code Start */
     
     Route::any('sampleVCard','HomeController@sampleVCardPage');
     
     /* Sample Card Code End */
     
   }); 

 Route::group([ 'middleware' => ['auth_front' ,'web_mid']], function () {
     
       Route::get('wizard1','WizardController@wizard1');
       Route::get('wizard2','WizardController@wizard2');
       Route::get('wizard3','WizardController@wizard3');
       Route::get('dashboard','DashboardController@showdashboard');
       Route::get('dashboard','DashboardController@showdashboard');
       Route::any('logout','UserController@logout');
     
     
     /* User Information Code Start */
     
    Route::post('userInformationSave','DashboardController@userInformationStore');
    Route::post('userInformationProfileSave','DashboardController@userInformationProfileStore');
    Route::post('userThemeSave','DashboardController@userThemeStore');
     
     /* User Information Code End */
     
     /* About Code Start */
     
     Route::any('about','AboutController@aboutPage');
     Route::any('aboutSave','AboutController@aboutStore');
     
     /* About Code End */
     
     /* Profile Photo Code Start */
     
     Route::any('profilePhoto','ProfilePhotoController@profilePhotoPage');
     Route::any('profilePhotoSave','ProfilePhotoController@profilePhotoStore');
     
     /* Profile Photo Code End */
     
     /* Logo Code Start */
     
     Route::any('companyLogo','ProfilePhotoController@companyLogoPage');
     Route::any('companyLogoSave','ProfilePhotoController@companyLogoStore');
     
     /* Logo Code End */
     
     /* Skil Code Start */
     
     Route::any('skil','SkilController@skilPage');
     Route::any('addSkil','SkilController@addSkilPage');
     Route::post('skilSave','SkilController@skilStore');
     Route::get('skilUpdate/{skil_id}','SkilController@skilUpdate');
     Route::post('skilEditSave','SkilController@skilEditStore');
     Route::get('skilDelete/{skil_id}','SkilController@skilDeleteFormat');
     
     /* Skil Code End */
     
     /* Achievement Code Start */
     
     Route::any('achievement','AchievementController@achievementPage');
     Route::any('addAchievement','AchievementController@addAchievementPage');
     Route::post('achievementSave','AchievementController@achievementStore');
     Route::get('achievementUpdate/{achievement_id}','AchievementController@achievementUpdate');
     Route::post('achievementEditSave','AchievementController@achievementEditStore');
     Route::get('achievementDelete/{achievement_id}','AchievementController@achievementDeleteFormat');
     
     /* Achievement Code End */
     
     /* Achievement Code Start */
     
     Route::any('experience','ExperienceController@experiencePage');
     Route::any('addExperience','ExperienceController@addExperiencePage');
     Route::post('experienceSave','ExperienceController@experienceStore');
     Route::get('experienceUpdate/{experience_id}','ExperienceController@experienceUpdate');
     Route::post('experienceEditSave','ExperienceController@experienceEditStore');
     Route::get('experienceDelete/{experience_id}','ExperienceController@experienceDeleteFormat');
     
     /* Achievement Code End */
     
     /* Eduction Code Start */
     
     Route::any('education','EducationController@educationPage');
     Route::any('addEducation','EducationController@addEducationPage');
     Route::post('educationSave','EducationController@educationStore');
     Route::get('educationUpdate/{education_id}','EducationController@educationUpdate');
     Route::post('educationEditSave','EducationController@educationEditStore');
     Route::get('educationDelete/{education_id}','EducationController@educationDeleteFormat');
     
     
     /* Eduction Code End */
     
     /* Social Link Code Start */
     
     Route::any('socialLink','SocialLinkController@socialLinkPage');
     Route::any('addSocialLink','SocialLinkController@addSocialLinkPage');
     Route::post('socialLinkSave','SocialLinkController@socialLinkStore');
     Route::get('socialLinkUpdate/{sociallink_id}','SocialLinkController@socialLinkUpdate');
     Route::post('socialLinkEditSave','SocialLinkController@socialLinkEditStore');
     Route::get('socialLinkDelete/{sociallink_id}','SocialLinkController@socialLinkDeleteFormat');
     
     
     /* Social Link Code End */
     
     /* Payment Link Code Start */
     
     Route::any('paymentLink','SocialLinkController@paymentLinkPage');
     Route::any('addPaymentLink','SocialLinkController@addPaymentLinkPage');
     Route::post('paymentLinkSave','SocialLinkController@paymentLinkStore');
     Route::get('paymentLinkUpdate/{paymentlink_id}','SocialLinkController@paymentLinkUpdate');
     Route::post('paymentLinkEditSave','SocialLinkController@paymentLinkEditStore');
     Route::get('paymentLinkDelete/{paymentlink_id}','SocialLinkController@paymentLinkDeleteFormat');
     
     
     /* Payment Link Code End */
     
     
     /* Shoping Link Code Start */
     
     Route::any('shopingLink','SocialLinkController@shopingLinkPage');
     Route::any('addShopingLink','SocialLinkController@addShopingLinkPage');
     Route::post('shopingLinkSave','SocialLinkController@shopingLinkStore');
     Route::get('shopingLinkUpdate/{shopinglink_id}','SocialLinkController@shopingLinkUpdate');
     Route::post('shopingLinkEditSave','SocialLinkController@shopingLinkEditStore');
     Route::get('shopingLinkDelete/{shopinglink_id}','SocialLinkController@shopingLinkDeleteFormat');
     
     
     /* Shoping Link Code End */


     /* Password Update Code Start */

     Route::any('changePassword','PasswordUpdateController@changePasswordPage');

     Route::any('passwordsUpdate/{id}','PasswordUpdateController@passwordsUpdatePage');

     Route::post('forgotPasswordSave', 'PasswordUpdateController@forgotPasswordStore');

     /* Password Update Code End */
     
     
     /* Theme Code Start */
     
     Route::any('themeSelect','ThemeController@themeSelectPage');
     Route::post('themeEditSave','ThemeController@themeEditStore');
     
     /* Theme Code End */
     
     /* Check Out Code Start */
     
     Route::any('payment', 'CartController@paymentPage');
     Route::get('checkCoupenApply', 'CartController@checkCoupenApply');
     Route::post('paymentNow', 'CheckoutController@paymentNowSave');
     Route::any('paytm-callback', 'CheckoutController@paytmcallback');
     
     /* Check Out Code End */
     
     /* PreViewe Code Start */
     
      Route::any('preViewCard/{visitor_id}','PreViewCardCardController@preViewCardPage');
     
     /* PreViewe Code End */
     
     
     
     /* Product Code Start */
     
     Route::any('product', 'ProductController@productPage');
     Route::any('addProduct', 'ProductController@addProductPage');
     Route::post('productSave', 'ProductController@productStore');
     Route::get('productUpdate/{product_id}', 'ProductController@productUpdatePage');
     Route::get('productDelete/{product_id}', 'ProductController@productDeleteFormat');
     Route::post('productEditSave', 'ProductController@productEditStoer');
     
     /* Product Code End */
     
     
     
     
     
   }); 

/* --------------------------------- Student Code End --------------------------------- */


/*------------------------------ Backend Master Admin Code Start ------------------------------*/

Route::group(array('prefix' => 'masterAdmin','namespace'=>'masterAdmin'), function(){
   Route::group([ 'middleware' => ['guest_admin']], function () {
        Route::any('/', ['as' => '/', 'uses' => 'UserController@login']);
        Route::any('/login', ['as' => 'login', 'uses' => 'UserController@login']);
  });

   
 Route::group([ 'middleware' => ['auth_admin']], function () {
        Route::any('/dashboard',['as' => 'dashboard', 'uses' =>'DashboardController@showDashboard']);
        Route::any('logout', ['as' => 'logout', 'uses' =>'UserController@logout']);
     
     
     /* Change Password Code Start */
     
     Route::get('admin_change_password', ['as' => 'admin_change_password', 'uses' =>'PasswordUpdateController@admin_change_password_list']);
     
     Route::get('change_password', ['as' => 'change_password', 'uses' =>'PasswordUpdateController@change_password_list']);

     Route::any('passwordUpdate/{id}', ['as' => 'passwordUpdate', 'uses' =>'PasswordUpdateController@passwordUpdateForamt']);

     Route::post('change_password_update', ['as' => 'change_password_update', 'uses' =>'PasswordUpdateController@change_password_update_store']);
     
     Route::post('passwordStatusUpdate', ['as' => 'passwordStatusUpdate', 'uses' =>'PasswordUpdateController@passwordStatusUpdateSave']);


     /* Change Password Code End */
     
     
     /* Add Link Code Start */
     
     Route::get('link', ['as' => 'link', 'uses' =>'LinkController@linkPage']);
     
     Route::get('addLink', ['as' => 'addLink', 'uses' =>'LinkController@addLinkPage']);
     
     Route::post('linkSave', ['as' => 'linkSave', 'uses' =>'LinkController@linkStore']);
     
     Route::post('linkStatusUpdate', ['as' => 'linkStatusUpdate', 'uses' =>'LinkController@linkStatusUpdateStore']);
     
     Route::get('linkUpdate/{link_id}', ['as' => 'linkUpdate', 'uses' =>'LinkController@linkUpdatePage']);
     
     Route::post('linkEditSave', ['as' => 'linkEditSave', 'uses' =>'LinkController@linkEditStore']);
     
     
     Route::get('linkDelete/{link_id}', ['as' => 'linkDelete', 'uses' =>'LinkController@linkDeleteFormat']);
     
     
     /* Add Link Code End */
     
     
     
     /* Payment Link Code Start */
     
     Route::get('payment', ['as' => 'payment', 'uses' =>'LinkController@paymentPage']);
     
     Route::get('addPayment', ['as' => 'addPayment', 'uses' =>'LinkController@addPaymentPage']);
     
     Route::post('paymentSave', ['as' => 'paymentSave', 'uses' =>'LinkController@paymentStore']);
     
     Route::post('paymentStatusUpdate', ['as' => 'paymentStatusUpdate', 'uses' =>'LinkController@paymentStatusUpdateStore']);
     
     Route::get('paymentUpdate/{payment_id}', ['as' => 'paymentUpdate', 'uses' =>'LinkController@paymentUpdatePage']);
     
     Route::post('paymentEditSave', ['as' => 'paymentEditSave', 'uses' =>'LinkController@paymentEditStore']);
     
     
     Route::get('paymentDelete/{payment_id}', ['as' => 'paymentDelete', 'uses' =>'LinkController@paymentDeleteFormat']);
     
     
     /* Payment Link Code End */
     
     
     /* Shoping Link Code Start */
     
     Route::get('shoping', ['as' => 'shoping', 'uses' =>'LinkController@shopingPage']);
     
     Route::get('addShoping', ['as' => 'addShoping', 'uses' =>'LinkController@addShopingPage']);
     
     Route::post('shopingSave', ['as' => 'shopingSave', 'uses' =>'LinkController@shopingStore']);
     
     Route::post('shopingStatusUpdate', ['as' => 'shopingStatusUpdate', 'uses' =>'LinkController@shopingStatusUpdateStore']);
     
     Route::get('shopingUpdate/{shoping_id}', ['as' => 'shopingUpdate', 'uses' =>'LinkController@shopingUpdatePage']);
     
     Route::post('shopingEditSaveshopingEditSave', ['as' => 'shopingEditSave', 'uses' =>'LinkController@shopingEditStore']);
     
     
     Route::get('shopingDelete/{shoping_id}', ['as' => 'shopingDelete', 'uses' =>'LinkController@shopingDeleteFormat']);
     
     
     /* Shoping Link Code End */
     
     /* VCard Feature Code Start */
     
     Route::get('vCard', ['as' => 'vCard', 'uses' =>'VCardController@vCardPage']);
     Route::get('addVCard', ['as' => 'addVCard', 'uses' =>'VCardController@addVCardPage']);
     Route::post('vCardSave', ['as' => 'vCardSave', 'uses' =>'VCardController@vCardStore']);
     Route::get('vCardUpdate/{v_card_feature_id}', ['as' => 'vCardUpdate', 'uses' =>'VCardController@vCardUpdatePage']);
     Route::post('vCardEditSave', ['as' => 'vCardEditSave', 'uses' =>'VCardController@vCardEditStore']);
     Route::get('vCardDelete/{v_card_feature_id}', ['as' => 'vCardDelete', 'uses' =>'VCardController@vCardDeleteFormat']);
     
     /* VCard Feature Code End */
     
     /* Site Address Code Start */

         Route::get('addressUpdate', ['as' => 'addressUpdate', 'uses' =>'SiteController@addressUpdatePage']);

         Route::post('addressEdit_save', ['as' => 'addressEdit_save', 'uses' =>'SiteController@addressEditUpdate']);
     
     /* Site Address Code End */
     
     /* Contact Code Start */

	     Route::get('contact', ['as' => 'contact', 'uses' =>'ContactController@contactPage']);

	    Route::get('contactDelete/{contact_id}', ['as' => 'contactDelete', 'uses' =>'ContactController@contactDelete_format']);
     
     /* Contact Code End */
     
     /* Faq Code Start */
     
      Route::get('faqImage', ['as' => 'faqImage', 'uses' =>'FaqController@faqImagePage']);
      Route::get('faqUpdate/{faq_id}', ['as' => 'faqUpdate', 'uses' =>'FaqController@faqUpdatePage']);
      Route::post('faqEditSave', ['as' => 'faqEditSave', 'uses' =>'FaqController@faqEditStore']);
     
     /* Faq Code End */
     
     /* Faq Description Code Start */
     
     Route::get('faq', ['as' => 'faq', 'uses' =>'FaqController@faqPage']);
     Route::get('addFaq', ['as' => 'addFaq', 'uses' =>'FaqController@addFaqPage']);
     Route::post('faqSave', ['as' => 'faqSave', 'uses' =>'FaqController@faqStore']);
     Route::get('faqdesUpdate/{faq_des_id}', ['as' => 'faqdesUpdate', 'uses' =>'FaqController@faqdesUpdatePage']);
     Route::post('faqdesEditSave', ['as' => 'faqdesEditSave', 'uses' =>'FaqController@faqdesEditStore']);
     Route::get('faqdesDelete/{faq_des_id}', ['as' => 'faqdesDelete', 'uses' =>'FaqController@faqdesDeleteFormat']);
     
     /* Faq Description Code End */

     /* Amount Code Start */
     
      Route::get('amount', ['as' => 'amount', 'uses' =>'AmountController@amountPage']);
      Route::get('amountUpdate/{amount_id}', ['as' => 'amountUpdate', 'uses' =>'AmountController@amountUpdatePage']);
      Route::post('amountEditSave', ['as' => 'amountEditSave', 'uses' =>'AmountController@amountEditStore']);
     
     /* Amount Code End */

     /* Faq Description Code Start */
     
     Route::get('coupon', ['as' => 'coupon', 'uses' =>'AmountController@couponPage']);

     Route::get('addCoupon', ['as' => 'addCoupon', 'uses' =>'AmountController@addCouponPage']);

     Route::post('couponSave', ['as' => 'couponSave', 'uses' =>'AmountController@couponStore']);

     Route::get('couponUpdate/{coupon_id}', ['as' => 'couponUpdate', 'uses' =>'AmountController@couponUpdatePage']);

     Route::post('couponEditSave', ['as' => 'couponEditSave', 'uses' =>'AmountController@couponEditStore']);

     Route::get('couponDelete/{coupon_id}', ['as' => 'couponDelete', 'uses' =>'AmountController@couponDeleteFormat']);
     
     /* Faq Description Code End */
     
     /* Themes Code Start */
     
     Route::get('theme', ['as' => 'theme', 'uses' =>'ThemeController@themePage']);
     
     Route::get('addTheme', ['as' => 'addTheme', 'uses' =>'ThemeController@addThemePage']);
     
     Route::post('themeSave', ['as' => 'themeSave', 'uses' =>'ThemeController@themeStore']);
     
     Route::post('themeStatusUpdate', ['as' => 'themeStatusUpdate', 'uses' =>'ThemeController@themeStatusUpdateStore']);
     
     Route::get('themeUpdate/{theme_slug_id}', ['as' => 'themeUpdate', 'uses' =>'ThemeController@themeUpdatePage']);
     
     Route::post('themeEditSave', ['as' => 'themeEditSave', 'uses' =>'ThemeController@themeEditStore']);
     
     Route::get('themeDelete/{theme_slug_id}', ['as' => 'themeDelete', 'uses' =>'ThemeController@themeDeleteFormat']);
     
     
     
     /* Themes Code End */
     
     
     /* User Details Code Start */
     
     Route::get('usersDetails', ['as' => 'usersDetails', 'uses' =>'UserDetailController@usersDetails']);
     
     Route::get('userInformationDetailShow/{user_id}', ['as' => 'userInformationDetailShow', 'uses' =>'UserDetailController@userInformationDetailShowPage']);
     
     Route::post('registerUserUpdate', ['as' => 'registerUserUpdate', 'uses' =>'UserDetailController@registerUserUpdateStore']);
     
     
     /* Excel File Download Code Start */
     
     Route::get('export', ['as' => 'export', 'uses' =>'UserDetailController@export']);
     Route::get('importExportView', ['as' => 'importExportView', 'uses' =>'UserDetailController@importExportView']);
     Route::post('import', ['as' => 'import', 'uses' =>'UserDetailController@import'])->name('import'); 
     
     /* Excel File Download Code End */
     
     /* User Details Code End */
     
     
     /* Banner Code Start */
     
     Route::get('mainBanner', ['as' => 'mainBanner', 'uses' =>'DashboardController@mainBannerPage']);
     
     Route::get('subBanner', ['as' => 'subBanner', 'uses' =>'DashboardController@subBannerPage']);
     
     Route::get('bannerUpdate/{banner_id}', ['as' => 'bannerUpdate', 'uses' =>'DashboardController@bannerUpdatePage']);
     
     Route::post('bannerEditSave', ['as' => 'bannerEditSave', 'uses' =>'DashboardController@bannerEditStore']);
     
     /* Banner Code End */

     
      });

});
