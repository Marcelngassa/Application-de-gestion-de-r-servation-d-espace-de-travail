$(document).ready( function () {
    // Initialisation du DataTable
    $('#table_reservation_id').DataTable();
    $('#table_espace_id').DataTable();
    $('#table_formule_id').DataTable(); 
    $('#table_agence_id').DataTable();  

    // Initialisation de DatePicker
    //$( "#datepicker" ).datepicker({ minDate: -20, maxDate: "+1M +10D" });
    $( "#reservation1_dateDebut_reservation" ).datepicker({
        format: 'dd-MM-yyyy',
        minDate: 0, 
        maxDate: "+1M +15D",
    });
    $( "#reservation1_datefin_reservation" ).datepicker({
        format: 'dd-MM-yyyy'
    });
   $( "#reservation1_heureDebut_reservation" ).TimeType({
        format: 'hh-mm-ss',
        minDateTime: 0, 
        maxDateTime: "+20h +30m",
    });
    $( "#reservation1_heureFin_reservation" ).TimeType({
        format: 'hh-mm-ss'
    });

    /*$('#reservation1_heureDebut_reservation .time').timepicker({
      'showDuration': true,
      'timeFormat': 'g:ia'
    });
    $('#reservation1_heureFin_reservation .time').timepicker({
      'showDuration': true,
      'timeFormat': 'g:ia'
    });
  
    $('#reservation1_dateDebut_reservation .date').datepicker({
      'format': 'yyyy-m-d',
      'autoclose': true
    });
    $('#reservation1_dateFin_reservation .date').datepicker({
      'format': 'yyyy-m-d',
      'autoclose': true
    });

    $( function(input){
    
        return jq(input).timepicker('getTime');
      },
    
      updateTime.function(input, dateObj),{
    
        jq(input){timepicker('setTime', dateObj)}
    
      },
    
      setMinTime.function(input, dateObj),{
  
        jq(input){timepicker('option','minTime', dateObj)}
      },
       
      
      // defaults for bootstrap datepicker; override when using other input widgets
    
      function(input){
      
        return input.value && jq(input).datepicker('getDate');
    
      },
      
      function(input, dateObj){
    
        jq(input).datepicker('update', dateObj);
    
      }
    )*/
     
      
  
    // initialize datepair
    //$('#datepairExample').datepair();

    $( function() {
        var dateFormat = "dd-mm-yy"
          from = $( "#reservation1_dateDebut_reservation" )
            .datepicker({
              defaultDate: "+1w",
              changeMonth: true,
              numberOfMonths: 3,
            })
            .on( "change", function() {
              to.datepicker( "option", "minDate", getDate( this ) );
            }),
          to = $( "#reservation1_datefin_reservation" ).datepicker({
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 3
          })
          .on( "change", function() {
            from.datepicker( "option", "maxDate", getDate( this ) );
          });
     
        function getDate( element ) {
          var date;
          try {
            date = $.datepicker.parseDate( dateFormat, element.value );
          } catch( error ) {
            date = null;
          }
     
          return date;
        }
      } );
     
    /*$( function() {
        var dateTimeFormat = "hh-mm-ss"
          from = $( "#heureDebut_reservation" )
            .dateTimeFormat({
              defaultDateTime: "+1h",
              changeHour: true,
              numberOfhours: 3,
            })
            .on( "change", function() {
              to.dateTimeFormat( "option", "minDateTime", getDateTime( this ) );
            }),
          to = $( "#heureFin_reservation" ).dateTimeFormat({
            defaultDateTime: "+1h",
              changeHour: true,
              numberOfhours: 3,
          })
          .on( "change", function() {
            from.dateTimeFormat( "option", "maxDateTime", getDateTime( this ) );
          });
     
        function getDateTime( element ) {
          var dateTimeFormat;
          try {
            dateTimeFormat = $.dateTimeFormat.parseDate( dateTimeFormat, element.value );
          } catch( error ) {
            dateTimeFormat = null;
          }
     
          return dateTimeFormat;
        }
      } );*/

      /* Fonction Heure */
        function TimeType() {
            var heure;
            date = new Date();
            h = date.getHours();
            m = date.getMinutes();
            s = date.getSeconds();
            hh = date.getHours();
            h = h > 12 ? h % 12 : h;
        
            heure = (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s + (hh < 12 ? ' am' : ' pm');
            
            document.querySelector('#time').innerHTML = heure;
            
            return heure;
        }
        TimeType();
} );
