<?php

return [
	// version numbers for which API documentation and Guide are available
	// the first item must be the latest version
	'api' => [
        '3.0',
		'22.0',
		'2.0',
		'1.1',
		'1.0',
	],

	// detailed information about current major versions e.g. for display on the download page
	'version-info' => [
	    '3.0' => [
            'status' => 'beta',
            'min-php-version' => '8.0.0',
            'support-until' => false,
            'security-until' => false,
            'github-url' => 'https://github.com/yiisoft/app',
            'git-url' => 'git@github.com:yiisoft/app.git',
            'svn-url' => 'https://github.com/yiisoft/app/trunk/',
            'summary' => <<<HTML
				Yii 3.0 is a new generation of Yii on top of PHP 8.
				It is aimed at both fast and long-term project with testability and modularity in mind.
				Yii 3.0 is not compatible with version 2.0.
HTML
        ],

		'2.0' => [
			'status' => 'stable',
			// TODO doc download
			// - guide pdf
			// - blog pdf
			// - api html
			'min-php-version' => '5.4.0',
			'support-until' => false,
			'security-until' => false,
			'github-url' => 'https://github.com/yiisoft/yii2',
			'git-url' => 'git@github.com:yiisoft/yii2.git',
			'svn-url' => 'https://github.com/yiisoft/yii2/trunk/',
			'summary' => <<<HTML
				Yii 2.0 is a complete rewrite of Yii on top of PHP 5.4.0.
				It is aimed to be a state-of-the-art of the new generation of PHP framework.
				Yii 2.0 is not compatible with version 1.1.
HTML
		],
		'1.1' => [
			'status' => 'maintenance',
			// TODO doc download
			// - guide pdf
			// - blog pdf
			// - api html
			'download-url'=>'https://github.com/yiisoft/yii/releases/download/1.1.33/yii-1.1.33.6e3cf8',
			'min-php-version' => '5.1.0',
			'support-until' => 'December 31, 2016 ',
			'security-until' => 'December 31, 2029 ',
			'github-url' => 'https://github.com/yiisoft/yii',
			'git-url' => 'git@github.com:yiisoft/yii.git',
			'svn-url' => 'https://github.com/yiisoft/yii/trunk/',
			'summary' => <<<HTML
				Yii 1.1 is currently under <a href="https://www.yiiframework.com/news/90/update-on-yii-1-1-support-and-end-of-life/">maintenance mode</a>.
		        Continued support and bug fixes for this version have been provided until December 31, 2016.
		        Security fixes and compatibility for current PHP versions will be provided until at least December 31, 2029.
HTML
		],
		'1.0' => [
			'status' => 'deprecated',
			// TODO doc download
			// - guide pdf
			// - blog pdf
			// - api html
			'min-php-version' => '5.1.0',
			'support-until' => 'not supported anymore!',
			'security-until' => 'not supported anymore!',
			'github-url' => 'https://github.com/yiisoft/yii',
			'git-url' => 'git@github.com:yiisoft/yii.git',
			'svn-url' => 'https://github.com/yiisoft/yii/trunk/',
			'summary' => <<<HTML
				Yii 1.0 is the first version of Yii Framework. It is superseded by Yii 1.1 and <strong>not supported anymore</strong>.
HTML
		],
	],
	'minor-versions' => [
		'2.0' => [
            '2.0.56' => 'Dec 18, 2026',
            '2.0.55' => 'May 9, 2026',
            '2.0.54' => 'Jan 10, 2026',
            '2.0.53' => 'Jun 27, 2025',
            '2.0.52' => 'Feb 13, 2025',
            '2.0.51' => 'Jul 18, 2024',
            '2.0.50' => 'May 30, 2024',
            '2.0.49' => 'Aug 30, 2023',
            '2.0.48' => 'May 22, 2023',
            '2.0.47' => 'November 18, 2022',
            '2.0.46' => 'August 19, 2022',
            '2.0.45' => 'February 11, 2022',
            '2.0.44' => 'December 30, 2021',
            '2.0.43' => 'August 09, 2021',
            '2.0.42' => 'May 05, 2021',
            '2.0.41' => 'March 4, 2021',
            '2.0.40' => 'December 23, 2020',
            '2.0.39' => 'November 10, 2020',
            '2.0.38' => 'September 14, 2020',
            '2.0.37' => 'August 7, 2020',
            '2.0.36' => 'July 8, 2020',
            '2.0.35' => 'May 2, 2020',
            '2.0.34' => 'March 26, 2020',
            '2.0.33' => 'March 24, 2020',
            '2.0.32' => 'January 22, 2020',
            '2.0.31' => 'December 18, 2019',
            '2.0.30' => 'November 20, 2019',
            '2.0.29' => 'October 22, 2019',
            '2.0.28' => 'October 8, 2019',
            '2.0.27' => 'September 18, 2019',
            '2.0.26' => 'September 3, 2019',
            '2.0.25' => 'August 13, 2019',
            '2.0.24' => 'July 30, 2019',
            '2.0.23' => 'July 16, 2019',
            '2.0.22' => 'July 2, 2019',
            '2.0.21' => 'June 18, 2019',
            '2.0.20' => 'June 4, 2019',
            '2.0.19' => 'May 21, 2019',
            '2.0.18' => 'April 23, 2019',
			'2.0.17' => 'March 22, 2019',
			'2.0.16' => 'January 30, 2019',
			'2.0.15' => 'March 20, 2018',
			'2.0.14' => 'February 19, 2018',
			'2.0.13' => 'November 2, 2018',
			'2.0.12' => 'June 5, 2017',
			'2.0.11' => 'February 1, 2017',
			'2.0.10' => 'October 20, 2016',
			'2.0.9' => 'July 11, 2016',
			'2.0.8' => 'April 28, 2016',
			'2.0.7' => 'February 14, 2016',
			'2.0.6' => 'August 05, 2015',
			'2.0.5' => 'July 11, 2015',
			'2.0.4' => 'May 10, 2015',
			'2.0.3' => 'March 01, 2015',
			'2.0.2' => 'January 11, 2015',
			'2.0.1' => 'December 07, 2014',
			'2.0.0' => 'October 12, 2014',
			'2.0.0-rc' => 'September 27, 2014',
			'2.0.0-beta' => 'April 13, 2014',
			'2.0.0-alpha' => 'December 1, 2013',
		],
		'1.1' => [
            '1.1.33' => 'December 1, 2026',
            '1.1.32' => 'December 23, 2025',
            '1.1.31' => 'April 10, 2025',
            '1.1.30' => 'October 14, 2024',
            '1.1.29' => 'November 14, 2023',
            '1.1.28' => 'February 28, 2023',
            '1.1.27' => 'November 21, 2022',
            '1.1.26' => 'September 30, 2022',
            '1.1.25' => 'December 13, 2021',
            '1.1.24' => 'June 7, 2021',
            '1.1.23' => 'December 2, 2020',
			'1.1.22' => 'January 16, 2020',
			'1.1.21' => 'April 2, 2019',
			'1.1.20' => 'July 6, 2018',
			'1.1.19' => 'June 8, 2017',
			'1.1.18' => 'April 19, 2017',
			'1.1.17' => 'January 13, 2016',
			'1.1.16' => 'December 21, 2014',
			'1.1.15' => 'June 29, 2014',
			'1.1.14' => 'August 11, 2013',
			'1.1.13' => 'December 30, 2012',
			'1.1.12' => 'August 19, 2012',
			'1.1.11' => 'July 29, 2012',
			'1.1.10' => 'February 12, 2012',
			'1.1.9' => 'January 1, 2012',
			'1.1.8' => 'June 26, 2011',
			'1.1.7' => 'March 27, 2011',
			'1.1.6' => 'January 16, 2011',
			'1.1.5' => 'November 14, 2010',
			'1.1.4' => 'September 5, 2010',
			'1.1.3' => 'July 4, 2010',
			'1.1.2' => 'May 2, 2010',
			'1.1.1' => 'March 14, 2010',
			'1.1.0' => 'January 10, 2010',
			'1.1rc' => 'December 13, 2009',
			'1.1b' => 'November 1, 2009',
			'1.1a' => 'October 1, 2009',
		],
		'1.0' => [
			'1.0.12' => 'March 14, 2010',
			'1.0.11' => 'December 13, 2009',
			'1.0.10' => 'October 18, 2009',
			'1.0.9' => 'September 6, 2009',
			'1.0.8' => 'August 9, 2009',
			'1.0.7' => 'July 5, 2009',
			'1.0.6' => 'June 7, 2009',
			'1.0.5' => 'May 10, 2009',
			'1.0.4' => 'April 5, 2009',
			'1.0.3' => 'March 1, 2009',
			'1.0.2' => 'February 1, 2009',
			'1.0.1' => 'January 4, 2009',
			'1.0' => 'December 3, 2008',
			'1.0rc' => 'November 2008',
			'1.0b' => 'October 2008',
			'1.0a' => 'October 2008',
		],
	],
	/*
	'yii1.revisions' => [

		'1.1.17' => '',
		'1.1.16' => '',
		'1.1.15' => '',
		'1.1.14' => '',
		'1.1.13' => '',
		'1.1.12' => '',
		'1.1.11' => '',
		'1.1.10' => '',
		'1.1.9' => '',
		'1.1.8' => '',
		'1.1.7' => '',
		'1.1.6' => '',
		'1.1.5' => '',
		'1.1.4' => '',
		'1.1.3' => '',
		'1.1.2' => '',
		'1.1.1' => 'r1907',
		'1.1.0' => 'r1700',
		'1.1rc' => 'r1585',
		'1.1b' => 'r1504',
		'1.1a' => 'r1436', // docs are r 1435

		'1.0.12' => 'r1898',
		'1.0.11' => 'r1579',
		'1.0.10' => 'r1472',
		'1.0.9' => 'r1396',
		'1.0.8' => 'r1317',
		'1.0.7' => 'r1212',
		'1.0.6' => 'r1102',
		'1.0.5' => 'r1018',
		'1.0.4' => 'r920',
		'1.0.3' => 'r780', // r775 also exists
		'1.0.2' => 'r614',
		'1.0.1' => 'r473',
		'1.0' => 'r322',
		'1.0rc' => 'r187',
		'1.0b' => 'r110',
		'1.0a' => 'r39',
	],*/
];
