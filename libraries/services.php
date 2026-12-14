<?php

declare(strict_types=1);

use nexadb\ConfigStorage\Relation;
use nexadb\ConfigStorage\RelationCleanup;

return [
    'services' => [
        'advisor' => [
            'class' => nexadb\Advisor::class,
            'arguments' => [
                '$dbi' => '@dbi',
                '$expression' => '@expression_language',
            ],
        ],
        'browse_foreigners' => [
            'class' => nexadb\BrowseForeigners::class,
            'arguments' => ['@template'],
        ],
        'config' => [
            'class' => nexadb\Config::class,
            'arguments' => [CONFIG_FILE],
        ],
        'central_columns' => [
            'class' => nexadb\Database\CentralColumns::class,
            'arguments' => ['@dbi'],
        ],
        'check_user_privileges' => [
            'class' => nexadb\CheckUserPrivileges::class,
            'arguments' => ['@dbi'],
        ],
        'create_add_field' => [
            'class' => nexadb\CreateAddField::class,
            'arguments' => ['@dbi'],
        ],
        'designer' => [
            'class' => nexadb\Database\Designer::class,
            'arguments' => [
                '$dbi' => '@dbi',
                '$relation' => '@relation',
                '$template' => '@template',
            ],
        ],
        'designer_common' => [
            'class' => nexadb\Database\Designer\Common::class,
            'arguments' => [
                '$dbi' => '@dbi',
                '$relation' => '@relation',
            ],
        ],
        'error_handler' => [
            'class' => nexadb\ErrorHandler::class,
        ],
        'error_report' => [
            'class' => nexadb\ErrorReport::class,
            'arguments' => [
                '@http_request',
                '@relation',
                '@template',
                '@config',
            ],
        ],
        'events' => [
            'class' => nexadb\Database\Events::class,
            'arguments' => [
                '@dbi',
                '@template',
                '@response',
            ],
        ],
        'export' => [
            'class' => nexadb\Export::class,
            'arguments' => ['@dbi'],
        ],
        'export_options' => [
            'class' => nexadb\Export\Options::class,
            'arguments' => [
                '@relation',
                '@export_template_model',
            ],
        ],
        'export_template_model' => [
            'class' => nexadb\Export\TemplateModel::class,
            'arguments' => ['@dbi'],
        ],
        'expression_language' => [
            'class' => Symfony\Component\ExpressionLanguage\ExpressionLanguage::class,
        ],
        'flash' => [
            'class' => nexadb\FlashMessages::class,
        ],
        'http_request' => [
            'class' => nexadb\Utils\HttpRequest::class,
        ],
        'import' => [
            'class' => nexadb\Import::class,
        ],
        'import_simulate_dml' => [
            'class' => nexadb\Import\SimulateDml::class,
            'arguments' => ['@dbi'],
        ],
        'insert_edit' => [
            'class' => nexadb\InsertEdit::class,
            'arguments' => ['@dbi'],
        ],
        'navigation' => [
            'class' => nexadb\Navigation\Navigation::class,
            'arguments' => [
                '@template',
                '@relation',
                '@dbi',
            ],
        ],
        'normalization' => [
            'class' => nexadb\Normalization::class,
            'arguments' => [
                '$dbi' => '@dbi',
                '$relation' => '@relation',
                '$transformations' => '@transformations',
                '$template' => '@template',
            ],
        ],
        'operations' => [
            'class' => nexadb\Operations::class,
            'arguments' => [
                '$dbi' => '@dbi',
                '$relation' => '@relation',
            ],
        ],
        'partitioning_maintenance' => [
            'class' => nexadb\Partitioning\Maintenance::class,
            'arguments' => ['$dbi' => '@dbi'],
        ],
        'relation' => [
            'class' => Relation::class,
            'arguments' => ['$dbi' => '@dbi'],
        ],
        'relation_cleanup' => [
            'class' => RelationCleanup::class,
            'arguments' => [
                '@dbi',
                '@relation',
            ],
        ],
        'replication' => [
            'class' => nexadb\Replication::class,
        ],
        'replication_gui' => [
            'class' => nexadb\ReplicationGui::class,
            'arguments' => [
                '$replication' => '@replication',
                '$template' => '@template',
            ],
        ],
        'response' => [
            'class' => nexadb\ResponseRenderer::class,
            'factory' => [nexadb\ResponseRenderer::class, 'getInstance'],
        ],
        'server_plugins' => [
            'class' => nexadb\Server\Plugins::class,
            'arguments' => ['@dbi'],
        ],
        'server_privileges' => [
            'class' => nexadb\Server\Privileges::class,
            'arguments' => [
                '@template',
                '@dbi',
                '@relation',
                '@relation_cleanup',
                '@server_plugins',
            ],
        ],
        'server_privileges_account_locking' => [
            'class' => nexadb\Server\Privileges\AccountLocking::class,
            'arguments' => ['@dbi'],
        ],
        'sql' => [
            'class' => nexadb\Sql::class,
            'arguments' => [
                '@dbi',
                '@relation',
                '@relation_cleanup',
                '@operations',
                '@transformations',
                '@template',
            ],
        ],
        'sql_query_form' => [
            'class' => nexadb\SqlQueryForm::class,
            'arguments' => ['$template' => '@template'],
        ],
        'status_data' => [
            'class' => nexadb\Server\Status\Data::class,
        ],
        'status_monitor' => [
            'class' => nexadb\Server\Status\Monitor::class,
            'arguments' => ['@dbi'],
        ],
        'status_processes' => [
            'class' => nexadb\Server\Status\Processes::class,
            'arguments' => ['@dbi'],
        ],
        'table_indexes' => [
            'class' => nexadb\Table\Indexes::class,
            'arguments' => ['$response' => '@response', '$template' => '@template', '$dbi' => '@dbi'],
        ],
        'table_maintenance' => [
            'class' => nexadb\Table\Maintenance::class,
            'arguments' => ['$dbi' => '@dbi'],
        ],
        'table_search' => [
            'class' => nexadb\Table\Search::class,
            'arguments' => ['$dbi' => '@dbi'],
        ],
        'template' => [
            'class' => nexadb\Template::class,
        ],
        'tracking' => [
            'class' => nexadb\Tracking::class,
            'arguments' => [
                '$sqlQueryForm' => '@sql_query_form',
                '$template' => '@template',
                '$relation' => '@relation',
                '$dbi' => '@dbi',
            ],
        ],
        'transformations' => [
            'class' => nexadb\Transformations::class,
        ],
        'user_password' => [
            'class' => nexadb\UserPassword::class,
            'arguments' => ['@server_privileges'],
        ],
        'user_preferences' => [
            'class' => nexadb\UserPreferences::class,
        ],
        nexadb\DatabaseInterface::class => 'dbi',
        nexadb\FlashMessages::class => 'flash',
        nexadb\ResponseRenderer::class => 'response',
    ],
];
