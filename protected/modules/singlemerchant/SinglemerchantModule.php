<?php
/* ********************************************************
 *   Single merchant Module
 *
 *   Last Update : 20 June 2018 Version 1.0
 *   Last Update : 06 July 2018 Version 1.1
 *   Last Update : 11 July 2018 Version 1.2
 *   Last Update : 01 March  2018 Version 1.2.1
 *   Last Update : 30 May 2018 Version  2.0
***********************************************************/

class SinglemerchantModule extends CWebModule
{	
	
	public function init()
	{
		
		$session = Yii::app()->session;
		
		// this method is called when the module is being created
		// you may place code here to customize the module or the application
		
		// import the module-level models and components
		$this->setImport(array(			
			'singlemerchant.components.*',
		));
		
		$ajaxurl=Yii::app()->baseUrl.'/singlemerchant/ajax';
		
		Yii::app()->clientScript->scriptMap=array(
          'jquery.js'=>false,
          'jquery.min.js'=>false
        );

		$cs = Yii::app()->getClientScript();  
		$cs->registerScript(
		  'ajaxurl',
		 "var ajaxurl='$ajaxurl'",
		  CClientScript::POS_HEAD
		);
		
		$csrfTokenName = Yii::app()->request->csrfTokenName;
        $csrfToken = Yii::app()->request->csrfToken;        
        
		$cs->registerScript(
		  "$csrfTokenName",
		 "var $csrfTokenName='$csrfToken';",
		  CClientScript::POS_HEAD
		);
		
		/*JS FILE*/
		Yii::app()->clientScript->registerScriptFile(
        Yii::app()->baseUrl . '/protected/modules/singlemerchant/assets/jquery-v3.3.1.js',
		CClientScript::POS_END
		);
				
		Yii::app()->clientScript->registerScriptFile(
        '//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js',
		CClientScript::POS_END
		);
						
		Yii::app()->clientScript->registerScriptFile(
        Yii::app()->baseUrl . '/protected/modules/singlemerchant/assets/chosen/chosen.jquery.min.js',
		CClientScript::POS_END
		);		
		
		Yii::app()->clientScript->registerScriptFile(
        Yii::app()->baseUrl . '/protected/modules/singlemerchant/assets/SimpleAjaxUploader.min.js',
		CClientScript::POS_END
		);		
		
		Yii::app()->clientScript->registerScriptFile(
        '//cdn.datatables.net/1.10.9/js/jquery.dataTables.min.js',
		CClientScript::POS_END
		);		
		Yii::app()->clientScript->registerScriptFile(
        '//cdn.datatables.net/plug-ins/1.10.9/api/fnReloadAjax.js',
		CClientScript::POS_END
		);		
				
		Yii::app()->clientScript->registerScriptFile(
        Yii::app()->baseUrl . '/protected/modules/singlemerchant/assets/noty-2.3.7/js/noty/packaged/jquery.noty.packaged.min.js',
		CClientScript::POS_END
		);		
		
		
		Yii::app()->clientScript->registerScriptFile(
        Yii::app()->baseUrl . '/protected/modules/singlemerchant/assets/jquery.sticky.js',
		CClientScript::POS_END
		);		
		
		Yii::app()->clientScript->registerScriptFile(
        'https://code.jquery.com/ui/1.12.1/jquery-ui.js',
		CClientScript::POS_END
		);		
		
		Yii::app()->clientScript->registerScriptFile(
        Yii::app()->baseUrl . '/protected/modules/singlemerchant/assets/singlemerchant.js?ver=1.0',
		CClientScript::POS_END
		);		
				
				
		/*CSS FILE*/
		$baseUrl = Yii::app()->baseUrl."/protected/modules/singlemerchant"; 
		$cs = Yii::app()->getClientScript();		
		$cs->registerCssFile("//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css");		
		$cs->registerCssFile("//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css");
		$cs->registerCssFile("//cdn.datatables.net/1.10.9/css/jquery.dataTables.min.css");		
		$cs->registerCssFile($baseUrl."/assets/animate.css");						
		$cs->registerCssFile($baseUrl."/assets/chosen/chosen.min.css");						
		$cs->registerCssFile($baseUrl."/assets/singlemerchant.css?ver=1.0");
	}

	public function beforeControllerAction($controller, $action)
	{		
		if(parent::beforeControllerAction($controller, $action))
		{
			// this method is called before any module controller action is performed
			// you may place customized code here									
			return true;
		}
		else
			return false;
	}
}