<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
define('FILE_READ_MODE', 0644);
define('FILE_WRITE_MODE', 0666);
define('DIR_READ_MODE', 0755);
define('DIR_WRITE_MODE', 0777);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/

define('FOPEN_READ',							'rb');
define('FOPEN_READ_WRITE',						'r+b');
define('FOPEN_WRITE_CREATE_DESTRUCTIVE',		'wb'); // truncates existing file data, use with care
define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE',	'w+b'); // truncates existing file data, use with care
define('FOPEN_WRITE_CREATE',					'ab');
define('FOPEN_READ_WRITE_CREATE',				'a+b');
define('FOPEN_WRITE_CREATE_STRICT',				'xb');
define('FOPEN_READ_WRITE_CREATE_STRICT',		'x+b');



$Base_path = 'https://www.seemore.in/';
$CDN_path = 'https://www.seemore.in/admin/';
defined('Base_path') OR define('Base_path', $Base_path);
defined('USER_DB') OR define('USER_DB','u693565330_seemore');


defined('TODAY_MATCH_URL') OR define('TODAY_MATCH_URL','https://www.livescore.com/_next/data/rBZqXyzFUTFIHBhe08WFB/en/cricket/india/ipl/kolkata-knight-riders-vs-royal-challengers-bangalore-in-kolkata/kolkata-knight-riders-vs-royal-challengers-bangalore/1459377.json?sport=cricket&dateOrCategory=intl-t20&stage=kolkata-knight-riders-v-royal-challengers-bangalore-in-kolkata&matchName=kolkata-knight-riders-vs-royal-challengers-bangalore&eventId=1459377');

defined('TODAY_MATCH_ID') OR define('TODAY_MATCH_ID','1459376');

/*

(function createGlobalNamespace(o, n, w) {
  window.ls || (window.ls = {}, window.globalLs = {}, window.ls.env = n, window.ls.version = w, window.ls.buildId = o), ["common", "config", "userInfo", "adsHelper"].forEach(function (o) {
    window.ls[o] || (window.ls[o] = {});
  });
})(
    'pCoZFavhqa3ZTGgLZl98c',
    'prod',
    '7.3.0-release-4354',
  )
  
https://www.livescore.com/_next/data/pCoZFavhqa3ZTGgLZl98c/en/cricket/ipl-t20/royal-challengers-bangalore-women-vs-delhi-capitals-women-in-bangalore/royal-challengers-bangalore-women-vs-delhi-capitals-women/1158863.json?sport=cricket&dateOrCategory=intl-t20&stage=royal-challengers-bangalore-women-vs-delhi-capitals-women-in-chennai-in-bangalore&matchName=royal-challengers-bangalore-women-vs-delhi-capitals-women&eventId=1158863
*/

defined('CDN_URL') OR define('CDN_URL', $CDN_path);


defined('TODAY_SUMMARY_TOKEN') OR define('TODAY_SUMMARY_TOKEN','sdVeCf4CY4Rav70IehP8Q');
defined('TODAY_MATCH_TOKEN') OR define('TODAY_MATCH_TOKEN','rBZqXyzFUTFIHBhe08WFB');

defined('TODAY_MATCH_JIO_ID') OR define('TODAY_MATCH_JIO_ID','3755271');

//904122

// defined('MAIN_DB') OR define('MAIN_DB','seemore');
/* End of file constants.php */
/* Location: ./application/config/constants.php */