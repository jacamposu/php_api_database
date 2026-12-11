<?php

class Config
{
    public string $concatSeparator;

    public object $db1;
    public object $db2;
    public object $Logs;
    public object $Auth;
    public object $Path;
    public object $app;
    public object $jwt;

    public int $rowsByPage;

    public function __construct()
    {
        $this->concatSeparator = ' - ';

        $this->db1 = (object)[
            'motor'   => 'mysql',
            'dbname'  => 'prototipo',
            'server'  => 'localhost',
            'port'    => 3306,
            'driver'  => 'MySQL',
            'charset' => 'utf8',
            'user'    => 'root',
            'pw'      => '1234'
        ];

        $this->db2 = (object)[
            'motor'   => 'mysql',
            'dbname'  => 'prototipologs',
            'server'  => 'localhost',
            'port'    => 3306,
            'driver'  => 'MySQL',
            'charset' => 'utf8',
            'user'    => 'root',
            'pw'      => '1234'
        ];

        $this->Logs = (object)[
            'createFileLogAfterChange' => false,
            'createSQLLogAfterChange'  => false,
            'createFileLogErrorDB'     => true,
            'createLoginLogDB'         => false,
            'createLoginLogFile'       => false,
            'extensionFile'            => 'json',
            'extensionFileLog'         => 'sql',
            'FormatDateFile'           => 'Ym'
        ];

        $this->Auth = (object)[
            'API_KEY' => 'prototipo_login_2026',
            'app' => (object)[
                'name' => 'prototipo'
            ],
            'env' => 'DEV'
        ];

        $this->Path = (object)[
            'Storage'         => 'C:/AppStorage',
            'ControlSQL'      => 'Control/SQL',
            'ErrorsDatabase'  => 'Errors/Database',
            'CommonLibraries' => 'C:/Lib/Internal'
        ];

        $this->rowsByPage = 50;

        $this->app = (object)[
            'deleteType' => 'logical'
        ];
        
        $this->jwt = (object)[
            'getTokenUrl' => 'http://localhost/api.jwt/JsonWebToken/GetToken/',
            'validateTokenUrl' => 'http://localhost/api.jwt/JsonWebToken/IsValidToken/',
            'DecodeTokenUrl' => 'http://localhost/api.jwt/JsonWebToken/DecodeToken/'
        ];

    }
}