<?php

namespace friek108\yii\rollbar;

use Rollbar\Rollbar as BaseRollbar;
use Yii;
use yii\base\BaseObject;

class Rollbar extends BaseObject
{
    public $enabled = true;
    public $accessToken;
    public $baseApiUrl = 'https://api.rollbar.com/api/1/';
    public $batchSize;
    public $batched;
    public $branch;
    public $codeVersion;
    public $environment;
    public $host;
    public $includedErrno;
    public $logger;
    public $personFn;
    public $root = '@app';
    public $scrubFields = ['passwd', 'password', 'secret', 'auth_token', '_csrf'];
    public $timeout = 3;
    public $localVarsDump;
    public $captureErrorStacktraces;
    public $proxy;
    public $custom;


    /**
     * @var array Exceptions to be ignored by yii2-rollbar
     * Format: ['name of the exception class', 'exception_property' => ['range', 'of', 'values], ...]
     */
    public $ignoreExceptions = [
        ['yii\web\HttpException', 'statusCode' => [404]],
    ];

    public function init()
    {
        if(!empty($this->root)) {
            $this->root = Yii::getAlias($this->root);
        }

        $arrayKeys = [
            'enabled'                 => 'enabled',
            'accessToken'             => 'access_token',
            'baseApiUrl'              => 'base_api_url',
            'batchSize'               => 'batch_size',
            'batched'                 => 'batched',
            'branch'                  => 'branch',
            'codeVersion'             => 'code_version',
            'environment'             => 'environment',
            'host'                    => 'host',
            'includedErrno'           => 'included_errno',
            'logger'                  => 'logger',
            'personFn'                => 'person_fn',
            'root'                    => 'root',
            'scrubFields'             => 'scrub_fields',
            'timeout'                 => 'timeout',
            'localVarsDump'           => 'local_vars_dump',
            'captureErrorStacktraces' => 'capture_error_stacktraces',
            'proxy'                   => 'proxy',
            'custom'                  => 'custom',
        ];

        $config     = [];
        $properties = get_object_vars($this);
        foreach($properties as $property => $v) {
            if(isset($arrayKeys[$property]) && isset($this->$property)) {
                $config[$arrayKeys[$property]] = $this->$property;
            }
        }

        BaseRollbar::init($config, false, false, false);
    }
}
