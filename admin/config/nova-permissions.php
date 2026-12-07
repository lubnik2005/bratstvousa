<?php

return [
    /*
    |--------------------------------------------------------------------------
    | User model class
    |--------------------------------------------------------------------------
    */

    'user_model' => 'App\Models\User',

    /*
    |--------------------------------------------------------------------------
    | Nova User resource tool class
    |--------------------------------------------------------------------------
    */

    'user_resource' => 'App\Nova\User',

    /*
    |--------------------------------------------------------------------------
    | The group associated with the resource
    |--------------------------------------------------------------------------
    */

    'role_resource_group' => 'Other',

    /*
    |--------------------------------------------------------------------------
    | Database table names
    |--------------------------------------------------------------------------
    | When using the "HasRoles" trait from this package, we need to know which
    | table should be used to retrieve your roles. We have chosen a basic
    | default value but you may easily change it to any table you like.
    */

    'table_names' => [
        'roles' => 'roles',

        'role_permission' => 'role_permission',

        'role_user' => 'role_user',

        'users' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Application Permissions
    |--------------------------------------------------------------------------
    */
    'permissions' => [
        'view users' => [
            'display_name' => 'View users',
            'description' => 'Can view users',
            'group' => 'User',
        ],

        'create users' => [
            'display_name' => 'Create users',
            'description' => 'Can create users',
            'group' => 'User',
        ],

        'edit users' => [
            'display_name' => 'Edit users',
            'description' => 'Can edit users',
            'group' => 'User',
        ],

        'delete users' => [
            'display_name' => 'Delete users',
            'description' => 'Can delete users',
            'group' => 'User',
        ],

        'view roles' => [
            'display_name' => 'View roles',
            'description' => 'Can view roles',
            'group' => 'Role',
        ],

        'create roles' => [
            'display_name' => 'Create roles',
            'description' => 'Can create roles',
            'group' => 'Role',
        ],

        'edit roles' => [
            'display_name' => 'Edit roles',
            'description' => 'Can edit roles',
            'group' => 'Role',
        ],

        'delete roles' => [
            'display_name' => 'Delete roles',
            'description' => 'Can delete roles',
            'group' => 'Role',
        ],

        // YouthEvents Start
        'view youth_events' => [
            'display_name' => 'View youth events',
            'description' => 'Can view youth events',
            'group' => 'Youth Event',
        ],
        'create youth_events' => [
            'display_name' => 'Create youth events',
            'description' => 'Can create youth events',
            'group' => 'Youth Event',
        ],
        'edit youth_events' => [
            'display_name' => 'Edit youth events',
            'description' => 'Can edit youth events',
            'group' => 'Youth Event',
        ],
        'delete youth_events' => [
            'display_name' => 'Delete youth events',
            'description' => 'Can delete youth events',
            'group' => 'Youth Event',
        ],
        // YouthEvents End

        // YouthNewsArticle Start
        'view youth_news_article' => [
            'display_name' => 'View youth news article',
            'description' => 'Can view youth news article',
            'group' => 'Youth News Article',
        ],
        'create youth_news_article' => [
            'display_name' => 'Create youth news article',
            'description' => 'Can create youth news article',
            'group' => 'Youth News Article',
        ],
        'edit youth_news_article' => [
            'display_name' => 'Edit youth news article',
            'description' => 'Can edit youth news article',
            'group' => 'Youth News Article',
        ],
        'delete youth_news_article' => [
            'display_name' => 'Delete youth news article',
            'description' => 'Can delete youth news article',
            'group' => 'Youth News Article',
        ],
        // YouthNewsArticle End

        // ChildrensEvent Start
        'view childrens_events' => [
            'display_name' => 'View childrens events',
            'description' => 'Can view childrens events',
            'group' => 'Childrens Event',
        ],
        'create childrens_events' => [
            'display_name' => 'Create childrens events',
            'description' => 'Can create childrens events',
            'group' => 'Childrens Event',
        ],
        'edit childrens_events' => [
            'display_name' => 'Edit childrens events',
            'description' => 'Can edit childrens events',
            'group' => 'Childrens Event',
        ],
        'delete childrens_events' => [
            'display_name' => 'Delete childrens events',
            'description' => 'Can delete childrens events',
            'group' => 'Childrens Event',
        ],
        // ChildrensEvent End

        // ChildrensNewsArticle Start
        'view childrens_news_article' => [
            'display_name' => 'View childrens news article',
            'description' => 'Can view childrens news article',
            'group' => 'Childrens News Article',
        ],
        'create childrens_news_article' => [
            'display_name' => 'Create childrens news article',
            'description' => 'Can create childrens news article',
            'group' => 'Childrens News Article',
        ],
        'edit childrens_news_article' => [
            'display_name' => 'Edit childrens news article',
            'description' => 'Can edit childrens news article',
            'group' => 'Childrens News Article',
        ],
        'delete childrens_news_article' => [
            'display_name' => 'Delete childrens news article',
            'description' => 'Can delete childrens news article',
            'group' => 'Childrens News Article',
        ],
        // ChildrensNewsArticle End
        // ChildrensFiles start
        'view childrens_files' => [
            'display_name' => 'View childrens files',
            'description' => 'Can view childrens files',
            'group' => 'Childrens Files',
        ],
        'create childrens_files' => [
            'display_name' => 'Create childrens files',
            'description' => 'Can create childrens files',
            'group' => 'Childrens Files',
        ],
        'edit childrens_files' => [
            'display_name' => 'Edit childrens files',
            'description' => 'Can edit childrens files',
            'group' => 'Childrens Files',
        ],
        'delete childrens_files' => [
            'display_name' => 'Delete childrens files',
            'description' => 'Can delete childrens files',
            'group' => 'Childrens Files',
        ],
        // ChildrensFiles End
        // ChildrensFileCategory Start
        'view childrens_file_category' => [
            'display_name' => 'View childrens file category',
            'description' => 'Can view childrens file category',
            'group' => 'Childrens File Category',
        ],
        'create childrens_file_category' => [
            'display_name' => 'Create childrens file category',
            'description' => 'Can create childrens file category',
            'group' => 'Childrens File Category',
        ],
        'edit childrens_file_category' => [
            'display_name' => 'Edit childrens file category',
            'description' => 'Can edit childrens file category',
            'group' => 'Childrens File Category',
        ],
        'delete childrens_file_category' => [
            'display_name' => 'Delete childrens file category',
            'description' => 'Can delete childrens file category',
            'group' => 'Childrens File Category',
        ],
        // ChildrensFileCategory End
        // NewsArticles Start
        'view news_articles' => [
            'display_name' => 'View news articles',
            'description' => 'Can view news articles',
            'group' => 'News Articles',
        ],
        'create news_articles' => [
            'display_name' => 'Create news articles',
            'description' => 'Can create news articles',
            'group' => 'News Articles',
        ],
        'edit news_articles' => [
            'display_name' => 'Edit news articles',
            'description' => 'Can edit news articles',
            'group' => 'News Articles',
        ],
        'delete news_articles' => [
            'display_name' => 'Delete news articles',
            'description' => 'Can delete news articles',
            'group' => 'News Articles',
        ],

        // NewsArticles End
        // BibleEducationEvent Start
        'view bible_education_events' => [
            'display_name' => 'View Bible education events',
            'description' => 'Can view Bible education events',
            'group' => 'Bible Education Events',
        ],
        'create bible_education_events' => [
            'display_name' => 'Create Bible education events',
            'description' => 'Can create Bible education events',
            'group' => 'Bible Education Events',
        ],
        'edit bible_education_events' => [
            'display_name' => 'Edit Bible education events',
            'description' => 'Can edit Bible education events',
            'group' => 'Bible Education Events',
        ],
        'delete bible_education_events' => [
            'display_name' => 'Delete Bible education events',
            'description' => 'Can delete Bible education events',
            'group' => 'Bible Education Events',
        ],
        // BibleEducationEvent End

        // Churches Start
        'view churches' => [
            'display_name' => 'View churches',
            'description' => 'Can view churches',
            'group' => 'Churches',
        ],
        'create churches' => [
            'display_name' => 'Create churches',
            'description' => 'Can create churches',
            'group' => 'Churches',
        ],
        'edit churches' => [
            'display_name' => 'Edit churches',
            'description' => 'Can edit churches',
            'group' => 'Churches',
        ],
        'delete churches' => [
            'display_name' => 'Delete churches',
            'description' => 'Can delete churches',
            'group' => 'Churches',
        ],

        // Churches End

        // Gospel Events Start
        'view gospel_events' => [
            'display_name' => 'View gospel events',
            'description' => 'Can view gospel events',
            'group' => 'Gospel Events',
        ],
        'create gospel_events' => [
            'display_name' => 'Create gospel events',
            'description' => 'Can create gospel events',
            'group' => 'Gospel Events',
        ],
        'edit gospel_events' => [
            'display_name' => 'Edit gospel events',
            'description' => 'Can edit gospel events',
            'group' => 'Gospel Events',
        ],
        'delete gospel_events' => [
            'display_name' => 'Delete gospel events',
            'description' => 'Can delete gospel events',
            'group' => 'Gospel Events',
        ],
        // Gospel Events end

        // Family Events start
        'view family_events' => [
            'display_name' => 'View family events',
            'description' => 'Can view family events',
            'group' => 'Family Events',
        ],
        'create family_events' => [
            'display_name' => 'Create family events',
            'description' => 'Can create family events',
            'group' => 'Family Events',
        ],
        'edit family_events' => [
            'display_name' => 'Edit family events',
            'description' => 'Can edit family events',
            'group' => 'Family Events',
        ],
        'delete family_events' => [
            'display_name' => 'Delete family events',
            'description' => 'Can delete family events',
            'group' => 'Family Events',
        ],

        // Family Events end

        // Music Events Start
        'view music_events' => [
            'display_name' => 'View music events',
            'description' => 'Can view music events',
            'group' => 'Music Events',
        ],
        'create music_events' => [
            'display_name' => 'Create music events',
            'description' => 'Can create music events',
            'group' => 'Music Events',
        ],
        'edit music_events' => [
            'display_name' => 'Edit music events',
            'description' => 'Can edit music events',
            'group' => 'Music Events',
        ],
        'delete music_events' => [
            'display_name' => 'Delete music events',
            'description' => 'Can delete music events',
            'group' => 'Music Events',
        ],
        // Music Events end

        // General Events start
        'view general_events' => [
            'display_name' => 'View general events',
            'description' => 'Can view general events',
            'group' => 'General Events',
        ],
        'create general_events' => [
            'display_name' => 'Create general events',
            'description' => 'Can create general events',
            'group' => 'General Events',
        ],
        'edit general_events' => [
            'display_name' => 'Edit general events',
            'description' => 'Can edit general events',
            'group' => 'General Events',
        ],
        'delete general_events' => [
            'display_name' => 'Delete general events',
            'description' => 'Can delete general events',
            'group' => 'General Events',
        ],
        // General Events end
        // form submissions Start
        'view church_statistics' => [
            'display_name' => 'View and export church statistics',
            'description' => 'Access reports and charts without personal details',
            'group' => 'Statistics',
        ],
        'view church_statistics_contacts' => [
            'display_name' => 'View private statistics contacts',
            'description' => 'See submitter and church leader details on individual reports',
            'group' => 'Statistics',
        ],
        // form submissions Permissions
        'view form_submissions' => [
            'display_name' => 'View form submissions',
            'description' => 'Can view form submissions',
            'group' => 'Form Submissions',
        ],
        'create form_submissions' => [
            'display_name' => 'Create form submissions',
            'description' => 'Can create form submissions',
            'group' => 'Form Submissions',
        ],
        'edit form_submissions' => [
            'display_name' => 'Edit form submissions',
            'description' => 'Can edit form submissions',
            'group' => 'Form Submissions',
        ],
        'delete form_submissions' => [
            'display_name' => 'Delete form submissions',
            'description' => 'Can delete form submissions',
            'group' => 'Form Submissions',
        ],
        // form submissions End

        // Family News Articles Permissions
        'view family_news_articles' => [
            'display_name' => 'View family news articles',
            'description' => 'Can view family news articles',
            'group' => 'Family News Articles',
        ],
        'create family_news_articles' => [
            'display_name' => 'Create family news articles',
            'description' => 'Can create family news articles',
            'group' => 'Family News Articles',
        ],
        'edit family_news_articles' => [
            'display_name' => 'Edit family news articles',
            'description' => 'Can edit family news articles',
            'group' => 'Family News Articles',
        ],
        'delete family_news_articles' => [
            'display_name' => 'Delete family news articles',
            'description' => 'Can delete family news articles',
            'group' => 'Family News Articles',
        ],

        // Youth Leaders Start
        'view youth_leaders' => [
            'display_name' => 'View youth leaders',
            'description' => 'Can view youth leaders',
            'group' => 'Youth Leaders',
        ],
        'create youth_leaders' => [
            'display_name' => 'Create youth leaders',
            'description' => 'Can create youth leaders',
            'group' => 'Youth Leaders',
        ],
        'edit youth_leaders' => [
            'display_name' => 'Edit youth leaders',
            'description' => 'Can edit youth leaders',
            'group' => 'Youth Leaders',
        ],
        'delete youth_leaders' => [
            'display_name' => 'Delete youth leaders',
            'description' => 'Can delete youth leaders',
            'group' => 'Youth Leaders',
        ],
        // Youth Leaders End

        // Camp Registrations Start
        'view camp_registrations' => [
            'display_name' => 'View camp registrations',
            'description' => 'Can view camp registrations',
            'group' => 'Camp Registrations',
        ],
        'create camp_registrations' => [
            'display_name' => 'Create camp registrations',
            'description' => 'Can create camp registrations',
            'group' => 'Camp Registrations',
        ],
        'edit camp_registrations' => [
            'display_name' => 'Edit camp registrations',
            'description' => 'Can edit camp registrations',
            'group' => 'Camp Registrations',
        ],
        'delete camp_registrations' => [
            'display_name' => 'Delete camp registrations',
            'description' => 'Can delete camp registrations',
            'group' => 'Camp Registrations',
        ],
        // Camp Registrations End

        // Cash Eligibility Rules Start
        'view cash_eligibility_rules' => [
            'display_name' => 'View cash eligibility rules',
            'description' => 'Can view cash eligibility rules',
            'group' => 'Cash Eligibility Rules',
        ],
        'create cash_eligibility_rules' => [
            'display_name' => 'Create cash eligibility rules',
            'description' => 'Can create cash eligibility rules',
            'group' => 'Cash Eligibility Rules',
        ],
        'edit cash_eligibility_rules' => [
            'display_name' => 'Edit cash eligibility rules',
            'description' => 'Can edit cash eligibility rules',
            'group' => 'Cash Eligibility Rules',
        ],
        'delete cash_eligibility_rules' => [
            'display_name' => 'Delete cash eligibility rules',
            'description' => 'Can delete cash eligibility rules',
            'group' => 'Cash Eligibility Rules',
        ],
        // Cash Eligibility Rules End

        // Zeffy Payments Start
        'view zeffy_payments' => [
            'display_name' => 'View zeffy payments',
            'description' => 'Can view zeffy payments',
            'group' => 'Zeffy Payments',
        ],
        'create zeffy_payments' => [
            'display_name' => 'Create zeffy payments',
            'description' => 'Can create zeffy payments',
            'group' => 'Zeffy Payments',
        ],
        'edit zeffy_payments' => [
            'display_name' => 'Edit zeffy payments',
            'description' => 'Can edit zeffy payments',
            'group' => 'Zeffy Payments',
        ],
        'delete zeffy_payments' => [
            'display_name' => 'Delete zeffy payments',
            'description' => 'Can delete zeffy payments',
            'group' => 'Zeffy Payments',
        ],
        // Zeffy Payments End

        // Email Log Start
        'view email_log' => [
            'display_name' => 'View email log',
            'description' => 'Can view email log',
            'group' => 'Email Log',
        ],
        'create email_log' => [
            'display_name' => 'Create email log',
            'description' => 'Can create email log',
            'group' => 'Email Log',
        ],
        'edit email_log' => [
            'display_name' => 'Edit email log',
            'description' => 'Can edit email log',
            'group' => 'Email Log',
        ],
        'delete email_log' => [
            'display_name' => 'Delete email log',
            'description' => 'Can delete email log',
            'group' => 'Email Log',
        ],
        // Email Log End

        // Camp Paradise Start
        'view paradise_events' => [
            'display_name' => 'View paradise events',
            'description' => 'Can view paradise events',
            'group' => 'Camp Paradise',
        ],
        'create paradise_events' => [
            'display_name' => 'Create paradise events',
            'description' => 'Can create paradise events',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_events' => [
            'display_name' => 'Edit paradise events',
            'description' => 'Can edit paradise events',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_events' => [
            'display_name' => 'Delete paradise events',
            'description' => 'Can delete paradise events',
            'group' => 'Camp Paradise',
        ],
        'view paradise_rooms' => [
            'display_name' => 'View paradise rooms',
            'description' => 'Can view paradise rooms',
            'group' => 'Camp Paradise',
        ],
        'create paradise_rooms' => [
            'display_name' => 'Create paradise rooms',
            'description' => 'Can create paradise rooms',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_rooms' => [
            'display_name' => 'Edit paradise rooms',
            'description' => 'Can edit paradise rooms',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_rooms' => [
            'display_name' => 'Delete paradise rooms',
            'description' => 'Can delete paradise rooms',
            'group' => 'Camp Paradise',
        ],
        'view paradise_cots' => [
            'display_name' => 'View paradise beds',
            'description' => 'Can view paradise beds',
            'group' => 'Camp Paradise',
        ],
        'create paradise_cots' => [
            'display_name' => 'Create paradise beds',
            'description' => 'Can create paradise beds',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_cots' => [
            'display_name' => 'Edit paradise beds',
            'description' => 'Can edit paradise beds',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_cots' => [
            'display_name' => 'Delete paradise beds',
            'description' => 'Can delete paradise beds',
            'group' => 'Camp Paradise',
        ],
        'view paradise_reservations' => [
            'display_name' => 'View paradise reservations',
            'description' => 'Can view paradise reservations',
            'group' => 'Camp Paradise',
        ],
        'create paradise_reservations' => [
            'display_name' => 'Create paradise reservations',
            'description' => 'Can create paradise reservations',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_reservations' => [
            'display_name' => 'Edit paradise reservations',
            'description' => 'Can edit paradise reservations',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_reservations' => [
            'display_name' => 'Delete paradise reservations',
            'description' => 'Can delete paradise reservations',
            'group' => 'Camp Paradise',
        ],
        'view paradise_forms' => [
            'display_name' => 'View paradise forms',
            'description' => 'Can view paradise forms',
            'group' => 'Camp Paradise',
        ],
        'create paradise_forms' => [
            'display_name' => 'Create paradise forms',
            'description' => 'Can create paradise forms',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_forms' => [
            'display_name' => 'Edit paradise forms',
            'description' => 'Can edit paradise forms',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_forms' => [
            'display_name' => 'Delete paradise forms',
            'description' => 'Can delete paradise forms',
            'group' => 'Camp Paradise',
        ],
        'view paradise_attendees' => [
            'display_name' => 'View paradise campers',
            'description' => 'Can view paradise campers',
            'group' => 'Camp Paradise',
        ],
        'create paradise_attendees' => [
            'display_name' => 'Create paradise campers',
            'description' => 'Can create paradise campers',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_attendees' => [
            'display_name' => 'Edit paradise campers',
            'description' => 'Can edit paradise campers',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_attendees' => [
            'display_name' => 'Delete paradise campers',
            'description' => 'Can delete paradise campers',
            'group' => 'Camp Paradise',
        ],
        'view paradise_ledger' => [
            'display_name' => 'View paradise wallet ledger',
            'description' => 'Can view paradise wallet ledger',
            'group' => 'Camp Paradise',
        ],
        'create paradise_ledger' => [
            'display_name' => 'Create paradise wallet ledger',
            'description' => 'Can create paradise wallet ledger',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_ledger' => [
            'display_name' => 'Edit paradise wallet ledger',
            'description' => 'Can edit paradise wallet ledger',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_ledger' => [
            'display_name' => 'Delete paradise wallet ledger',
            'description' => 'Can delete paradise wallet ledger',
            'group' => 'Camp Paradise',
        ],
        'view paradise_zeffy_payments' => [
            'display_name' => 'View paradise zeffy payments',
            'description' => 'Can view paradise zeffy payments',
            'group' => 'Camp Paradise',
        ],
        'create paradise_zeffy_payments' => [
            'display_name' => 'Create paradise zeffy payments',
            'description' => 'Can create paradise zeffy payments',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_zeffy_payments' => [
            'display_name' => 'Edit paradise zeffy payments',
            'description' => 'Can edit paradise zeffy payments',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_zeffy_payments' => [
            'display_name' => 'Delete paradise zeffy payments',
            'description' => 'Can delete paradise zeffy payments',
            'group' => 'Camp Paradise',
        ],
        'view paradise_refund_requests' => [
            'display_name' => 'View paradise refund requests',
            'description' => 'Can view paradise refund requests',
            'group' => 'Camp Paradise',
        ],
        'create paradise_refund_requests' => [
            'display_name' => 'Create paradise refund requests',
            'description' => 'Can create paradise refund requests',
            'group' => 'Camp Paradise',
        ],
        'edit paradise_refund_requests' => [
            'display_name' => 'Edit paradise refund requests',
            'description' => 'Can edit paradise refund requests',
            'group' => 'Camp Paradise',
        ],
        'delete paradise_refund_requests' => [
            'display_name' => 'Delete paradise refund requests',
            'description' => 'Can delete paradise refund requests',
            'group' => 'Camp Paradise',
        ],
        // Camp Paradise End
    ],
];
