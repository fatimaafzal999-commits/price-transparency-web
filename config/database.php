<?php


use Aws\Credentials\CredentialProvider;
use Aws\SecretsManager\SecretsManagerClient;
use Aws\Exception\AwsException;
use Illuminate\Support\Str;

    if(env('APP_ENV') != 'local') {

        // $provider = CredentialProvider::defaultProvider();
        $provider = CredentialProvider::instanceProfile();


        $client = new SecretsManagerClient([
            'credentials' => $provider,
            'version' => 'latest',
            'region' => env('AWS_DEFAULT_REGION')
        ]);

        try {

            $result = $client->getSecretValue([
                'SecretId' => env('DB_SECRETMANAGER_SECRETID'),
            ]);

        }
        catch (AwsException $e) {

            $error = $e->getAwsErrorCode();
            if ( $error == 'DecryptionFailureException' ) { // Can't decrypt the protected secret text using the provided AWS KMS key.
                throw $e;
            }
            if ( $error == 'InternalServiceErrorException' ) { // An error occurred on the server side.
                throw $e;
            }
            if ( $error == 'InvalidParameterException' ) { // Invalid parameter value.
                throw $e;
            }
            if ( $error == 'InvalidRequestException' ) { // Parameter value is not valid for the current state of the resource.
                throw $e;
            }
            if ( $error == 'ResourceNotFoundException' ) { // Requested resource not found
                throw $e;
            }
        }

        // Decrypts secret using the associated KMS CMK, depends on whether the secret is a string or binary.
        if ( isset($result['SecretString']) ) {
            $secret = $result['SecretString'];
        } else {
            $secret = isset($result['SecretBinary']) ? base64_decode( $result['SecretBinary'] ) : '';
        }

        // Decode the secret json
        $secrets = json_decode( $secret, true );

        $connectionType = $secrets['DB_CONNECTION'];
        $connectionDB = $secrets['DB_DATABASE'];
        $connectionHost = $secrets['DB_HOST'];
        $connectionUser = $secrets['DB_USERNAME'];
        $connectionPass = $secrets['DB_PASSWORD'];
        $connectionPort = $secrets['DB_PORT'];

    }
    else{
        $connectionType = env('DB_CONNECTION', 'mysql');
        $connectionDB = env('DB_DATABASE');
        $connectionHost = env('DB_HOST');
        $connectionUser = env('DB_USERNAME');
        $connectionPass = env('DB_PASSWORD');
        $connectionPort = env('DB_PORT');
    }


return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => $connectionType,

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DATABASE_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        'mysql' => [
            'driver' => $connectionType,
            'url' => null,
            'host' => $connectionHost,
            'port' => $connectionPort,
            'database' => $connectionDB,
            'username' => $connectionUser,
            'password' => $connectionPass,
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'schema' => 'public',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
