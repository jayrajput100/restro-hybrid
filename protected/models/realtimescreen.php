 <div id="proContainer">
      <div id="ajaxproducts">
        <div id="proajax"></div>

        Jay
      </div>
</div>
<script type="text/javascript">
	function kitchen_onchange(kitchen_id) 
{
  var html_val='';
  $("#kitchen_wise_load").html(html_val);

  if(kitchen_id!="")
  {
    Get_Kitchen_Records(kitchen_id);
  }
}
</script>