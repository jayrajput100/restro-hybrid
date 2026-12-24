jQuery.fn.exists = function(){return this.length>0;}

var data_table;
var ajax_request;

function dump(data)
{
	console.debug(data);
}


function busy(e)
{
    if (e) {
        $('body').css('cursor', 'wait');	
    } else $('body').css('cursor', 'auto');        
    
    if (e) {
    	$("body").before("<div class=\"preloader\"></div>");
    } else $(".preloader").remove();
    
}


function nAlert(msg,alert_type)
{
	var n = noty({
		 text: msg,
		 type        : alert_type ,		 
		 theme       : 'relax',
		 layout      : 'topCenter',		 
		 timeout:2000,
		 animation: {
	        open: 'animated fadeInDown', // Animate.css class names
	        close: 'animated fadeOut', // Animate.css class names	        
	    }
	});
	
}

jQuery(document).ready(function() {
	
	 $( document ).on( "click", ".generate_keys", function() {
	 	callAjax('generateKeys','');
	 });
	 
	 $( document ).on( "click", ".remove_default_image", function() {
	 	$("#singleapp_default_image").val('');
	 	$(".my-thumb").attr("src",'');
	 });
	 	 
	 $( document ).on( "click", ".remove_icon", function() {
	 	data = $(this).data("id");
	 	dump(data);
	 	switch (data){
	 		case "push_icon":
	 		  $(".upload_push_icon").addClass("hide");
	 		  $("#singleapp_push_icon").val('');
	 		break;
	 		
	 		case "push_picture":
	 		  $(".upload_push_picture").addClass("hide");
	 		  $("#singleapp_push_picture").val('');
	 		break;
	 	}
	 	$(this).hide();
	 });
	 
	  if ( $("#upload-file").exists()) {
	   var uploader = new ss.SimpleUpload({
	       button: 'upload-file', // HTML element used as upload button
	       url: ajaxurl+"/upload", // URL of server-side upload handler
	       name: 'uploadfile', // Parameter name of the uploaded file
	       responseType: 'json',
	       allowedExtensions: ['png', 'jpeg','jpg'],
		   maxSize: 11024, // kilobytes
		   onExtError: function(filename,extension ){
			   nAlert( js_translation.invalid_file_extension ,"warning");
		   },
		   onSizeError: function (filename,fileSize){ 
			   nAlert( js_translation.invalid_file_size ,"warning");  
		   },       
		   onSubmit: function(filename, extension) {      	            
		   	  busy(true);
		   },	
		   onComplete: function(filename, response) {	   	  
		   	  dump(response);
		   	  busy(false);
		   	  if (response.code==1){	   	  	 	   	  	 
		   	  	 nAlert(response.msg,"success");
		   	  	 $("#singleapp_default_image").val(response.details.file_name);
		   	  	 $(".my-thumb").attr("src",response.details.file_url);
		   	  } else {
		   	  	 nAlert(response.msg,"warning");	   	  	 
		   	  }
		   }
	    });    
   }
   
	if ( $("#upload-push-icon").exists()) {
	   var uploader = new ss.SimpleUpload({
	       button: 'upload-push-icon', // HTML element used as upload button
	       url: ajaxurl+"/upload", // URL of server-side upload handler
	       name: 'uploadfile', // Parameter name of the uploaded file
	       responseType: 'json',
	       allowedExtensions: ['png', 'jpeg','jpg'],
		   maxSize: 11024, // kilobytes
		   onExtError: function(filename,extension ){
			   nAlert( js_translation.invalid_file_extension ,"warning");
		   },
		   onSizeError: function (filename,fileSize){ 
			   nAlert( js_translation.invalid_file_size ,"warning");  
		   },       
		   onSubmit: function(filename, extension) {      	            
		   	  busy(true);
		   },	
		   onComplete: function(filename, response) {	   	  
		   	  dump(response);
		   	  busy(false);
		   	  if (response.code==1){	   	  	 	   	  	 
		   	  	 nAlert(response.msg,"success");
		   	  	 $("#singleapp_push_icon").val(response.details.file_name);
		   	  	 $(".upload_push_icon").attr("src",response.details.file_url);
		   	  	 $(".upload_push_icon").removeClass("hide")
		   	  } else {
		   	  	 nAlert(response.msg,"warning");	   	  	 
		   	  }
		   }
	    });    
   }   
   
 if ( $("#upload-push-picture").exists()) {
	   var uploader = new ss.SimpleUpload({
	       button: 'upload-push-picture', // HTML element used as upload button
	       url: ajaxurl+"/upload", // URL of server-side upload handler
	       name: 'uploadfile', // Parameter name of the uploaded file
	       responseType: 'json',
	       allowedExtensions: ['png', 'jpeg','jpg'],
		   maxSize: 11024, // kilobytes
		   onExtError: function(filename,extension ){
			   nAlert( js_translation.invalid_file_extension ,"warning");
		   },
		   onSizeError: function (filename,fileSize){ 
			   nAlert( js_translation.invalid_file_size ,"warning");  
		   },       
		   onSubmit: function(filename, extension) {      	            
		   	  busy(true);
		   },	
		   onComplete: function(filename, response) {	   	  
		   	  dump(response);
		   	  busy(false);
		   	  if (response.code==1){	   	  	 	   	  	 
		   	  	 nAlert(response.msg,"success");
		   	  	 $("#singleapp_push_picture").val(response.details.file_name);
		   	  	 $(".upload_push_picture").attr("src",response.details.file_url);
		   	  	 $(".upload_push_picture").removeClass("hide")
		   	  } else {
		   	  	 nAlert(response.msg,"warning");	   	  	 
		   	  }
		   }
	    });    
   }   
   
   
   if ( $("#upload-certificate-dev").exists()) {
	   var uploader = new ss.SimpleUpload({
	       button: 'upload-certificate-dev', // HTML element used as upload button
	       url: ajaxurl+"/uploadCertificate", // URL of server-side upload handler
	       name: 'uploadfile', // Parameter name of the uploaded file
	       responseType: 'json',
	       allowedExtensions: ['pem'],
		   maxSize: 11024, // kilobytes
		   onExtError: function(filename,extension ){
			   nAlert( js_translation.invalid_file_extension ,"warning");
		   },
		   onSizeError: function (filename,fileSize){ 
			   nAlert( js_translation.invalid_file_size ,"warning");  
		   },       
		   onSubmit: function(filename, extension) {      	            
		   	  busy(true);
		   },	
		   onComplete: function(filename, response) {	   	  
		   	  dump(response);
		   	  busy(false);
		   	  if (response.code==1){	   	  	 	   	  	 
		   	  	 nAlert(response.msg,"success");
		   	  	 $("#singleapp_ios_push_dev_cer").val(response.details.file_name);
		   	  } else {
		   	  	 nAlert(response.msg,"warning");	   	  	 
		   	  }
		   }
	    });    
   }	
   
   if ( $("#upload-certificate-prod").exists()) {
	   var uploader = new ss.SimpleUpload({
	       button: 'upload-certificate-prod', // HTML element used as upload button
	       url: ajaxurl+"/uploadCertificate", // URL of server-side upload handler
	       name: 'uploadfile', // Parameter name of the uploaded file
	       responseType: 'json',
	       allowedExtensions: ['pem'],
		   maxSize: 11024, // kilobytes
		   onExtError: function(filename,extension ){
			   nAlert( js_translation.invalid_file_extension ,"warning");
		   },
		   onSizeError: function (filename,fileSize){ 
			   nAlert( js_translation.invalid_file_size ,"warning");  
		   },       
		   onSubmit: function(filename, extension) {      	            
		   	  busy(true);
		   },	
		   onComplete: function(filename, response) {	   	  
		   	  dump(response);
		   	  busy(false);
		   	  if (response.code==1){	   	  	 	   	  	 
		   	  	 nAlert(response.msg,"success");
		   	  	 $("#singleapp_ios_push_prod_cer").val(response.details.file_name);		   	  	 
		   	  } else {
		   	  	 nAlert(response.msg,"warning");	   	  	 
		   	  }
		   }
	    });    
   }	
      
   if ( $("#table_list").exists() ) {
       initTable();
   }
	
});
/*end ready*/

/*mycall*/
function callAjax(action, data)
{
	var ajax_uri = ajaxurl+"/"+action;	
	var ajax_request = $.ajax({
	  url: ajax_uri,
	  method: "GET",
	  data: data ,
	  dataType: "json",
	  timeout: 30000,
	  crossDomain: true,
	  beforeSend: function( xhr ) {       
         if(ajax_request != null) {	
         	ajax_request.abort();            
         } else {         	
         	busy(true);         	         
         }
      }
    });
    
    ajax_request.done(function( data ) {
    	dump("done ajax");
    	dump(data);
    	if ( data.code==1){
    		switch (action)
    		{
    			case "generateKeys":
    			  $("#single_app_keys").val( data.details );
    			  $(".merchant_keys").html( data.details );
    			break;
    			
    			case "deletePages":
    			  data_table.fnReloadAjax();
    			break;
    			
    			default:
    			 nAlert(data.msg,"success")
    			break;
    		}
    	} else {
    		//failed
    		nAlert(data.msg,"success");
    	}
    });
	
    ajax_request.always(function() {
    	busy(false);
        dump("ajax always");
        ajax_request=null;          
    });
          
    /*FAIL*/
    ajax_request.fail(function( jqXHR, textStatus ) {    	
    	busy(false);
    	nAlert( jslang.failed + ": " + textStatus , 'warning' );        
    });     
}

function t(data){
	return data;
}

function initTable()
{		
	var params=$("#frm_table").serialize();	
		
	data_table = $('#table_list').dataTable({		
		   "iDisplayLength": 20,
	       "bProcessing": true, 	       
	       "bServerSide": true,	       
	       "sAjaxSource": ajaxurl+"/"+ $("#action").val()+"/?currentController=admin&"+params,	       
	       "aaSorting": [[ 0, "DESC" ]],	       
           "sPaginationType": "full_numbers",                 
           "bLengthChange": false,
	       "oLanguage":{	       	 	       	 
	       	   "sEmptyTable":    js_translation.tablet_1,
			    "sInfo":           js_translation.tablet_2,
			    "sInfoEmpty":      js_translation.tablet_3,
			    "sInfoFiltered":   js_translation.tablet_4,
			    "sInfoPostFix":    "",
			    "sInfoThousands":  ",",
			    "sLengthMenu":     js_translation.tablet_5,
			    "sLoadingRecords": js_translation.tablet_6,
			    "sProcessing":     js_translation.tablet_7,
			    "sSearch":         js_translation.tablet_8,
			    "sZeroRecords":    js_translation.tablet_9,
			    "oPaginate": {
			        "sFirst":    js_translation.tablet_10,
			        "sLast":     js_translation.tablet_11,
			        "sNext":     js_translation.tablet_12,
			        "sPrevious": js_translation.tablet_13
			    },
			    "oAria": {
			        "sSortAscending":  js_translation.tablet_14,
			        "sSortDescending": js_translation.tablet_15
			    }
	       },	       
	       "fnInitComplete": function(oSettings, json) {	       	  		      
		   }		
	});
	   		
}

/*VERSION 1.1*/
jQuery(document).ready(function() {
	
	$('.numeric_only').keyup(function () {     
      this.value = this.value.replace(/[^0-9\.]/g,'');
    });	
	
    if ( $("#upload-banner").exists()) {
	   var uploader = new ss.SimpleUpload({
	       button: 'upload-banner', // HTML element used as upload button
	       url: ajaxurl+"/upload", // URL of server-side upload handler
	       name: 'uploadfile', // Parameter name of the uploaded file
	       multipleSelect: true, 	
		   multipart: true,
           multiple: true,
	       responseType: 'json',
	       allowedExtensions: ['png', 'jpeg','jpg'],
		   maxSize: 11024, // kilobytes
		   onExtError: function(filename,extension ){
			   nAlert( js_translation.invalid_file_extension ,"warning");
		   },
		   onSizeError: function (filename,fileSize){ 
			   nAlert( js_translation.invalid_file_size ,"warning");  
		   },       
		   onSubmit: function(filename, extension) {      	            
		   	  busy(true);
		   },	
		   onComplete: function(filename, response) {	   	  
		   	  dump(response);
		   	  busy(false);
		   	  if (response.code==1){	   	  	 	   	  	 
		   	  	 nAlert(response.msg,"success");

		   	  	 html='<div class="text-center white-text blue m-2 square" style="background-image: url('+ "'" + response.details.file_url + "'" +')"  >';	   	  	 
		   	  	 html+='<a href="javascript:;" class="rm_banner"><i class="fa fa-times-circle"></i></a>';
		   	  	 
		   	  	 html+='<input type="hidden" name="banner[]" value="'+ response.details.file_name +'" >';
		   	  	 html+='</div>';
		   	  	 
		   	  	 $(".banner_preview").append(html);
		   	  	 
		   	  } else {
		   	  	 nAlert(response.msg,"warning");	   	  	 
		   	  }
		   }
	    });    
   }   
   
   $( "#sortable3" ).sortable();
   
   
   $( document ).on( "click", ".rm_banner", function() {
   	  $(this).parent().remove();
   });
    
});
/*END VERSION 1.1*/


function addValidationRequest()
{
	var params='';		
	params+="&YII_CSRF_TOKEN="+YII_CSRF_TOKEN;
	return params;
}

jQuery(document).ready(function() {	
	$( document ).on( "click", ".paynow_stripe", function() {			
		showPreloader(true);					
		stripe.redirectToCheckout({		  
		  sessionId: stripe_session,
		}).then(function (result) {
			showPreloader(true);		    
		    nAlert(result.error.message,"warning");	   	  	 
		});		
	});
	
    $( document ).on( "click", ".delete-pages", function() {		    	
    	var a = confirm( js_translation.are_you_sure );
    	if(a){	    	
    		
    		params =  "page_id=" + $(this).data('id');
    		params+= addValidationRequest();
    		callAjax("deletePages",params);
    	}	  		
	});	
	
	$('.nav-tabs a').click(function (e) {
	  e.preventDefault()
	  $(this).tab('show')
    });
	
});
/*end docu*/

function showPreloader(busy)
{
	if(busy){
	   $(".main-preloader").show(); 
	} else {
	   $(".main-preloader").hide(); 
	}
}

function empty(data)
{
	if (typeof data === "undefined" || data==null || data=="" ) { 
		return true;
	}
	return false;
}