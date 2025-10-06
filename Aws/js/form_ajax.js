$(function()
{
  function loadDataCountry()
  {
  $.ajax({
    url     : "../app/load-country.php",
    type    : "POST",
    success : function(data)
    {
         $("#country").append(data);
    }

  });
  }
  loadDataCountry();

    //loadDataState
    $("#country").on("change",function()
    {
      var country_id=$("#country").val();
      $.ajax({
      url     : "../app/load-state.php",
      method  : "POST",
      data    : {id:country_id},
      success : function(result)
      {
          $("#state").html(result);
      }
    });
  });

  //city load
  $("#state").on("change",function()
  {
      var state_id=$("#state").val();
      $.ajax({
          url      : "../app/load-city.php",
          method   : "POST",
          data     : {id:state_id},
          success  : function(result)
          {
              $("#city").html(result);
          }
      
      });
  });


    function loadData_qualifiactions()
    {
        $.ajax({
          url      : "../app/load-qualification.php",
          type     : "POST",
          success  : function(data)
          {
            $("#qualification").append(data);
          }
      
        });
      }
      loadData_qualifiactions();

});

