<?php

class Index
{
    private $_controller;
    private $_method;
    private $_params;
    private $_config;
    private $_lang;
    public $responseHTTP;

    public function __construct()
    {
        $this->Autoload();
        $this->responseHTTP = new HttpResponseClient();
        $this->_config = new Config();
    }

    public function Main()
    {  
        try {
            $loader = new LoaderResources();
            $this->_lang = $loader->GetLang('Es');
            $this->Init();
            $this->ValidateRequest();
            $this->UrlParams();
            $this->responseHTTP->Response(200, $this->LoadController());
        } catch(Exception $ex) {
            $this->responseHTTP->Response($ex->getCode(), ['error' => $ex->getMessage()]);
        }
    }

    private function ValidateRequest()
    {
        if(($_SERVER['HTTP_X_API_KEY'] ?? '') !== $this->_config->Auth->API_KEY)
            throw new Exception($this->_lang->InvalidApiKey, 401);
 
        if(!$this->VerifyHMAC())
            throw new Exception($this->_lang->InvalidSignature, 401);

        $auth = $this->GetAuthorizationHeader();

        if(!preg_match('/Bearer\s(\S+)/', $auth, $match))
            throw new Exception($this->_lang->InvalidAuthorization, 401);

        // $jwt = $match[1];

        // $payload = $this->ValidateToken($jwt);

        // if(!$payload)
        //     throw new Exception($this->Lang->InvalidToken, 401);
    }

    private function Init()
    {
        //error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
		//ini_set('ignore_repeated_errors', TRUE); // always use TRUE
		//ini_set('display_errors', TRUE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
		//ini_set('log_errors', TRUE); // Error/Exception file logging engine.
    }

    private function UrlParams()
    {
        $url = isset($_GET['url']) ? $_GET['url'] : '';
        $arrUrl = explode('/', $url);

        $this->_controller = $arrUrl[0];
        $this->_method = $arrUrl[0];
        $this->_params = '';

        // Se obienen los métodos
        if(!empty($arrUrl[1])){
            if($arrUrl[1] != ''){
                $this->_method = $arrUrl[1];
            }
        }

        // Se obtienen los parámetros
        if(!empty($arrUrl[2])){
            $arrGet = [];
            for($i=2; $i < count($arrUrl); $i++){
                $arrayUrl = explode('=', $arrUrl[$i]);
                if(isset($arrayUrl[0]) && isset($arrayUrl[1])){
                    $arrGet[$arrayUrl[0]] = $arrayUrl[1];
                }
            }
            $_GET = $arrGet;
        }
    }

    private function Autoload()
    {
        spl_autoload_register(function($class)
		{
			$directories = [
				'Lib/Shared/',
				'Lib/',
				'Models/',
				'Config/'
			];

			foreach($directories as $directory)
				if(file_exists($directory.$class.'.php')) 
					require_once $directory.$class.'.php';
		});
    }

    private function LoadController()
    {
        if(!file_exists('Controller/'.$this->_controller.'Controller.php')) throw new Exception("CONTROLLER NOT FOUND", 500);
        
        require_once 'Controller/'.$this->_controller.'Controller.php';
        $controller = $this->_controller.'Controller';
        $objectController = new $controller($this->_config);

        if(!method_exists($objectController, $this->_method)) throw new Exception("METHOD NOT FOUND", 500);
        
        return $objectController->{$this->_method}();
    }

    private function VerifyHMAC()
    {
        $body = file_get_contents("php://input");

        $signature = $_SERVER['HTTP_X_SIGNATURE'] ?? '';

        $timestamp = $_SERVER['HTTP_X_TIMESTAMP'] ?? '';

        if(abs(time()-$timestamp) > 60)
            return false;

        $expected = hash_hmac('sha256', $body.$timestamp, /*HMAC_SECRET*/'MiClaveHMACUltraSegura');

        //     echo $signature."=";
        // die( $expected);

        return hash_equals($expected, $signature);
    }

    private function GetAuthorizationHeader()
    {
        $headers = getallheaders();

        foreach ($headers as $key => $value) {
            if (strtolower(trim($key)) === 'authorization') {
                return trim($value);
            }
        }

        return null;
    }

    private function ValidateToken(string $jwt)
	{
		$tokenValidate = new JsonWebToken($this->_config);
		$respValidationToken = $tokenValidate->ValidateToken($jwt);
		if($respValidationToken['statusCode'] != 200) 
			throw new Exception('INVALID TOKEN',403);
	}
}

$index = new Index();
$index->Main();