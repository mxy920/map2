<?php
return array(
	'DB_TYPE'               => 'mysql',     // 数据库类型
	'DB_PORT'               => '3306',        // 端口
	'DB_PREFIX'             => 'sd_',    // 数据库表前缀

	'DB_HOST'                => 'localhost', // 服务器地址
	'DB_NAME'               => 'linq_lixuntec_co',         //  数据库名
	'DB_USER'                 => 'linq_lixuntec_co',     //  用户名
	'DB_PWD'                  => 'RTmzaMc6C6XGZf7f',          // 密码

	 // 'DB_HOST'                => 'localhost', // 服务器地址
	 // 'DB_NAME'               => 'zjl',          // 数据库名
	 // 'DB_USER'                 => 'root',      // 用户名
	 // 'DB_PWD'                  => 'password',          // 密码

	// 允许访问的模块列表
	'MODULE_ALLOW_LIST'    =>   array('Home','Back','Mobile'),
	'DEFAULT_MODULE'       =>    'Home',  // 默认模块
	'TMPL_FILE_DEPR'=>'/',
	// 'URL_PATHINFO_DEPR' => '_',
		 // URL地址不区分大小写
	'URL_CASE_INSENSITIVE' => true,
	//REWRITE模式
	'URL_MODEL' => 2,

		//邮箱
	'MAIL_HOST' =>'',//smtp服务器的名称
	'MAIL_SMTPAUTH' =>TRUE, //启用smtp认证
	'MAIL_USERNAME' =>'',//发件人的邮箱名
	'MAIL_PASSWORD' =>'',//163邮箱发件人授权密码
	'MAIL_FROM' =>'',//发件人邮箱地址
	'MAIL_FROMNAME'=>'找回密码',//发件人姓名
	'MAIL_CHARSET' =>'utf-8',//设置邮件编码
	'MAIL_ISHTML' =>TRUE, // 是否HTML格式邮件
	'MAIL_TITLE'=>'邮箱验证',//标题	
	'ADV_TYPE'=>array(
		1=>'首页Banner(1200*572)',
		2=>'首页大图1(1200*500)',
		3=>'首页大图2(1200*500)',
		4=>'首页大图3(1200*500)',
		5=>'首页大图4(1200*500)',
	),

	// 'APPID'=>'',
	// 'SECRET'=>'',
	'WEB_URL'=>'http://linq.lixuntec.com',
);