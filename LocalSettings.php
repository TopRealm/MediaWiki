<?php

## 设置用户代理
ini_set('user_agent', 'YsArchives/1.1');

## 防止外部执行PHP
if ( !defined( 'MEDIAWIKI' ) ) {
	exit;
}

## 站点名称
$wgSitename = "有兽档案馆";

## 域名地址
$wgServer = "https://youshou.wiki";

# 站点语言代码及变体
$wgLanguageCode = "zh";
$wgDefaultLanguageVariant = "zh-cn";
$wgVariantArticlePath = "/$2/$1";

# 时区
$wgLocaltimezone = "Asia/Shanghai";
date_default_timezone_set( $wgLocaltimezone );

## 脚本目录
$wgScriptPath = "";

## 条目地址（短链接）
$wgArticlePath = "/wiki/$1";
$wgUsePathInfo = true;

## 静态资源地址
$wgResourceBasePath = $wgScriptPath;

## SEO规范网址
$wgEnableCanonicalServerLink = true;

## 限制sitemap生成范围
$wgSitemapNamespaces = [
	0,
	4,  // Project
	6,  // File
	12, // Help
	14, // Category
	300 // Fanmade
];

## git版本显示
$wgGitBin = '/usr/bin/git';
$wgGitRepositoryViewers['https://git.qiuwen.net.cn/(.*?)(.git)?'] = 'https://git.qiuwen.net.cn/$1/commit/%H';
$wgGitRepositoryViewers['https://github.com/(.*?)(.git)?'] = 'https://github.com/$1/commit/%H';
$wgGitRepositoryViewers['https://gh-proxy.com/https://github.com/(.*?)(.git)?'] = 'https://github.com/$1/commit/%H';
$wgGitRepositoryViewers['https://gitee.com/(.*?)(.git)?'] = 'https://gitee.com/$1/commit/%H';
$wgGitInfoCacheDirectory = "/www/wwwroot/MediaWiki/cache/gitinfo";

## 性能限制
$wgMaxArticleSize = 81920;
$wgAPIMaxResultSize = 335544320; // 320 MiB
$wgMemoryLimit = "512M";

## 性能模式
$wgMiserMode = true;

## 使用GZIP
$wgUseGzip = true;

## 取消内容压缩
#$wgDisableOutputCompression = true;

# 不向 WMF 上报信息
$wgPingback = false;

## 缓存设置
# 缓存类型
$wgMainCacheType = CACHE_ACCEL;
$wgMainStash = CACHE_ACCEL;
$wgParserCacheType = CACHE_ACCEL;
$wgMessageCacheType = CACHE_ACCEL;
$wgSessionCacheType = CACHE_MEMCACHED;
$wgMemCachedPersistent = true;

# 解析器缓存有效期：1 天（与上游默认一致）
$wgParserCacheExpireTime = 60 * 60 * 24;

# i18n/l10n缓存、侧边栏缓存
$wgEnableSidebarCache = true;
$wgUseLocalMessageCache = true;
$wgSidebarCacheExpiry = 604800; // 1 week
$wgLocalisationCacheConf = [
	'class' => LocalisationCache::class,
	'store' => 'array',
	'storeClass' => false,
	'storeServer' => [],
	'forceRecache' => false,
	'storeDirectory' => __DIR__ . "/cache/l10n",
	'manualRecache' => true,
];

# ResourceLoader缓存控制
$wgResourceLoaderMaxage = [
	'versioned' => 30 * 24 * 60 * 60, // 30 days
	'unversioned' => 5 * 60 // 5 minutes
];

## 缓存目录，公共不可读写
$wgCacheDirectory = "$IP/cache";

# 文件缓存
$wgUseFileCache = true;
$wgFileCacheDirectory = $wgCacheDirectory;

## 邮件系统
require_once "/www/wwwroot/mw-utils/YsArchives-Settings/EmailSmtpPassword.php";
$wgEnableEmail = true;
$wgEnableUserEmail = true; # 用户可调整
$wgAllowHTMLEmail = true;
$wgEmergencyContact = "zorua@vip.qq.com";
$wgPasswordSender = "no-reply@notice.youshou.wiki";
$wgEnotifUserTalk = true; # 用户可调整
$wgEnotifWatchlist = true; # 用户可调整
$wgEmailAuthentication = true;
$wgUserEmailConfirmationTokenExpiry = 1800;
$wgEmailConfirmToEdit = true;

## 数据库设置
require_once "/www/wwwroot/mw-utils/YsArchives-Settings/DBPassword.php";

# 数据库表结构设置
$wgDBTableOptions = "ENGINE=InnoDB, DEFAULT CHARSET=binary";

# 共享数据表
# $wgSharedDB 未启用时无效
$wgSharedTables[] = "actor";

## 文件上传功能，上传大小由PHP POST值控制
$wgEnableUploads = true;
$wgAllowCopyUploads = true;
$wgCopyUploadsFromSpecialUpload = true;
$wgUseImageResize = true;
$wgUseImageMagick = true;
$wgMaxUploadSize = [
	'*' => 750 * 1024 * 1024, // 750 MB
	'url' => 2 * 1024 * 1024 * 1024, // 2 GB
];
#$wgImageMagickConvertCommand = '/usr/local/ImageMagick-7.1.0/bin/convert';
$wgResponsiveImages = true;
$wgNativeImageLazyLoading = true;
$wgFileExtensions = array_merge(
	$wgFileExtensions, [
		'svg', 'pdf', 'mp4'
	]
);
$wgAllowTitlesInSVG = true;
$wgSVGConverter = 'rsvg';
$wgSVGMaxSize = 4096;
$wgMediaInTargetLanguage = true;
$wgMaxImageArea = false;
$wgMaxAnimatedGifArea = 10e7; // 100MP

# 上传入口与外部上传目标
$wgUploadNavigationUrl = '/wiki/Special:UploadWizard';
$wgForeignUploadTargets = [];

# 拒绝使用维基共享资源（commons）
$wgUseInstantCommons = false;

## 旧版imagetag配置
$wgAllowImageTag = true;

## 编辑与解析器
# Diff引擎
$wgDiffEngine = "wikidiff2";
$wgDiff3 = "/usr/bin/diff3";

# 编辑缓存
$wgEnableEditRecovery = true;
$wgEditRecoveryExpiry = 60 * 60 * 24 * 7; // 7 days

# 修复页面移动产生的双重重定向
$wgFixDoubleRedirects = true;

# 分类按拼音排序
$wgCategoryCollation = 'pinyin-zh';

# ParserFunctions 字符串函数（须在扩展加载前设置）
$wgPFEnableStringFunctions = true;

## 用户偏好默认值
$wgDefaultUserOptions['imagesize'] = 2;
# 默认不监视
$wgDefaultUserOptions['watchdefault'] = 0;
## 空编辑摘要提醒
#$wgDefaultUserOptions['forceeditsummary'] = 1;

## 用户脚本与样式
# 启用全站JavaScript/CSS样式
$wgUseSiteJs = true;
$wgUseSiteCss = true;
$wgAllowUserJs = true;
$wgAllowUserCss = true;
$wgAllowSiteCSSOnRestrictedPages = true;
//$wgResourceLoaderEnableJSProfiler = true;

## 安全与认证
## 密钥
require_once "/www/wwwroot/mw-utils/YsArchives-Settings/SecretKeys.php";

## 更改此值会使所有现有会话登出
$wgAuthenticationTokenVersion = "1";

## 强制登录使用HTTPS
$wgSecureLogin = true;

# 密码策略
$wgPasswordPolicy['policies']['default']['MinimalPasswordLength'] = 8;
$wgPasswordPolicy['policies']['default']['MaximalPasswordLength'] = 128;

$wgApiFrameOptions = 'SAMEORIGIN';

# CDN
$wgUseCdn = true;
$wgUsePrivateIPs = true;
$wgCdnServersNoPurge[] = "0.0.0.0/0";
#$wgCdnServersNoPurge[] = "103.15.97.0/24";
#$wgCdnServersNoPurge[] = "49.7.41.0/24";
#$wgCdnServersNoPurge[] = "36.110.205.0/24";

# RateLimit频率限制
$wgRateLimits['edit']['user'] = [ 30, 30 ];
$wgRateLimits['create']['user'] = [ 30, 30 ];

## 外观
## 有兽档案馆Logo、favicon图标
$wgLogos = [
	'1x' => "https://image.youshou.wiki/e/e1/有兽档案馆绿色图书Logo.svg",
	'1.5x' => "https://image.youshou.wiki/e/e1/有兽档案馆绿色图书Logo.svg",
	'2x' => "https://image.youshou.wiki/e/e1/有兽档案馆绿色图书Logo.svg",
	'icon' => "https://image.youshou.wiki/e/e1/有兽档案馆绿色图书Logo.svg",
	'svg' => "https://image.youshou.wiki/e/e1/有兽档案馆绿色图书Logo.svg",
	'wordmark' => [
		'src' => "https://image.youshou.wiki/4/4f/有兽档案馆文字标志.svg", // 文字标志
		'1x' => "https://image.youshou.wiki/4/4f/有兽档案馆文字标志.svg",
		'width' => 145,
		'height' => 45,
	],
];
$wgFavicon = "https://youshou.wiki/favicon.ico";

## 不显示页面保护状态图标
$wgEnableProtectionIndicators = false;

## iOS“添加到主页”指定图标
$wgAppleTouchIcon = "https://image.youshou.wiki/thumb/0/0c/Touch-icon.png/150px-Touch-icon.png";

# 利用钩子添加主题色
#$wgHooks['BeforePageDisplay'][] = function (Outputpage $out, Skin $skin) {
#	$out->addMeta('theme-color', '#338c60');
#};

# 页底最近贡献者显示数量
$wgMaxCredits = 3;

## 版权声明与页脚
$wgRightsPage = ""; # 设置为描述授权/版权的 wiki 页面标题
$wgRightsUrl = "https://creativecommons.org/licenses/by-sa/4.0/deed.zh-hans";
$wgRightsText = "知识共享：署名-相同方式共享 4.0";
# 版权图标由下方页脚图标代替
$wgRightsIcon = null;

// 页脚图标
$wgFooterIcons["copyright"] = [
	"copyrighticon" => [
		"src" => "/resources/assets/cc-by-sa.svg",
		"url" => "https://creativecommons.org/licenses/by-sa/4.0/",
		"alt" => "知识共享署名-相同方式共享 4.0",
		"height" => "31",
		"width" => "88",
	],
	"WAF" => [
		"src" => "/resources/assets/SafeLine logo.svg",
		"url" => "https://waf-ce.chaitin.cn/",
		"alt" => "WAF Powered by SafeLine",
		"height" => "31",
		"width" => "88",
	],
];

# 页脚链接（数组顺序即显示顺序）
$wgHooks['SkinAddFooterLinks'][] = static function ( Skin $skin, string $key, array &$footerlinks ) {
	$infoMessages = [
		'extra-info' => 'copyright-info',
		'disclaimer-info' => 'disclaimer-info',
	];
	$placeLinks = [
		'TOS' => [ 'https://youshou.wiki/wiki/LIB:用户协议', 'TOS-footer' ],
		'copyrightfooterlink' => [ 'https://youshou.wiki/wiki/LIB:著作权条例', 'copyright-footerlink' ],
		'gongyue' => [ 'https://youshou.wiki/wiki/LIB:档案馆章程', 'gongyue-info' ],
		'uptime' => [ 'https://jiankong.zorua.top', 'uptime-monitor' ],
		'version' => [ 'https://youshou.wiki/wiki/Special:version', 'version-info' ],
		'qiuwen' => [ 'https://www.qiuwenbaike.cn', 'qiuwen-friendlink' ],
		'REPORT' => [ 'https://youshou.wiki/wiki/LIB:REPORT', 'REPORT' ],
		'miit-beian' => [ 'https://beian.miit.gov.cn/', 'miit-beian-number' ],
		'mps-beian' => [ 'http://www.beian.gov.cn/portal/registerSystemInfo?recordcode=14010702074458', 'mps-beian-number' ],
	];
	if ( $key === 'info' ) {
		foreach ( $infoMessages as $name => $msgKey ) {
			$footerlinks[$name] = \MediaWiki\Html\Html::rawElement( 'p', [], $skin->msg( $msgKey )->text() );
		}
	} elseif ( $key === 'places' ) {
		foreach ( $placeLinks as $name => $link ) {
			$footerlinks[$name] = \MediaWiki\Html\Html::element( 'a', [ 'href' => $link[0] ], $skin->msg( $link[1] )->text() );
		}
	}
};

## 工作队列
$wgJobRunRate = 0.1; # 10% 的请求会触发工作队列运行
$wgRunJobsAsync = true;

## 跨wiki导入来源
$wgImportSources = [
	'qwbk',
];

// 项目别名配置区
require_once "/www/wwwroot/mw-utils/YsArchives-Settings/NameSpaces.php";

// 扩展
$wgExtensionDirectory = "/www/wwwroot/mw-utils/YsArchives-Extensions";
require_once "/www/wwwroot/mw-utils/YsArchives-Extensions/LoadExtensions.php";

## 用户组和权限信息
# 保护级别指定
$wgAvailableRights[] = 'officialprotected';
$wgRestrictionLevels[] = 'officialprotected';
$wgAvailableRights[] = 'templateeditor';
$wgRestrictionLevels[] = 'templateeditor';
require_once "/www/wwwroot/mw-utils/YsArchives-Settings/UserRights.php";

# 启用皮肤
# 皮肤放在最后加载：SandboxLink和BetaFeatures等扩展需要先加载
$wgStyleDirectory = "/www/wwwroot/mw-utils/YsArchives-Skins";
require_once "/www/wwwroot/mw-utils/YsArchives-Skins/LoadSkins.php";

## 调试
$wgReadOnly = false;
# 显示异常详情（当前开启；生产环境建议关闭）
$wgShowExceptionDetails = true;

// 性能剖析：访问 ?forceprofile=1 生成 speedscope 日志（写入 /www/wwwroot/mwlogs/，需 excimer 扩展）
/*
if ( extension_loaded( 'excimer' ) && isset( $_GET['forceprofile'] ) ) {
	$excimer = new ExcimerProfiler();
	$excimer->setPeriod( 0.001 ); // 1ms
	$excimer->setEventType( EXCIMER_REAL );
	$excimer->start();
	register_shutdown_function( function () use ( $excimer ) {
		$excimer->stop();
		$data = $excimer->getLog()->getSpeedscopeData();
		$data['profiles'][0]['name'] = $_SERVER['REQUEST_URI'];
		file_put_contents( '/www/wwwroot/mwlogs/speedscope-' . ( new DateTime )->format( 'Y-m-d_His_v' ) . '-' . MW_ENTRY_POINT . '.json',
				json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
	} );
}
*/
