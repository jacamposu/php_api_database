<?php
/**
* ----------------------------------------------------------
* API DATABASE
* Class StoreProcedureController
* @return functions for mysql engine DB
* @version 1.0
* @package Controller
* @author Jose Antonio Campos Urquijo
* @copyright  Copyright (c)
* ----------------------------------------------------------
*/

class StoreProcedureController
{
	private LoaderResources $_loader;
	private object $_config;
    private Headers $_headers;
	private array $_allheaders;
	private mixed $_body;
	private $_db;
    private object $_lang;
    // private $_response;

    public function __construct($config)
    {
		$this->_config = $config;

		$this->_headers = new Headers();
		$this->_loader = new LoaderResources();
		$this->_auth = new Auth($this->_config);

		$this->_allheaders = getallheaders();
		$this->_body = json_decode(file_get_contents("php://input"));        
    }

    #region PUBLIC METHODS

    public function Exec()
	{
		$this->Main();

		$parameters = null;
		$model = $this->_body->query->model;
		$params = $this->_body->query->parameters;
		
		foreach($params as $param)
		{
			$parameters .= "'$param',";
		}

		$parameters = !is_null($parameters) ? rtrim($parameters,',') : '';

		return $this->_db->StoreProcedure($model, $parameters, 'db1');
	}

    #endregion

	#region PRIVATE METHODS

	private function Main()
	{
		$this->_headers->ValidateHeaders($this->_allheaders);
		$this->_headers->ValidateBody($this->_body);
		$this->_headers->SetEntryValues($this->_allheaders, $this->_body);
		$this->_headers->SetAuthorization();
		$this->_lang = $this->_loader->GetLang($this->_body->user->lang);
		$this->_db = new DatabaseQuery($this->_config, $this->_headers, $this->_lang);
	}

	#endregion
}