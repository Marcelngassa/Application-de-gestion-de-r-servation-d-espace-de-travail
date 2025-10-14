$(document).ready(function () { //perform actions when DOM is ready
  var z = 0; //for setting the initial z-index's
  var zz = 0; //for setting the initial z-index's
  var inAnimation = false; //flag for testing if we are in a animation
  var isFistRound = true; //flag for testing if we are in a animation
  var max = 0;
  var middle = 100;

  var innerMargin = 50;
  var overFlowWidth = 100;
  var widthCardHeader = $('.carte-header').width();
  var widthCardBody = $('.carte-body').width();


  $('.carte-body').each(function () { //set the initial z-index's
        ++z;//$(this).css('z-index', ++z); //apply increased z-index to <img>
  });

    max = z;
    zz = middle + max;


$('.carte-header').each(function () { //set the initial z-index's
        $(this).attr('style', 'z-index: '+zz--); //apply increased z-index to <img>
        //$(this).css('z-index', zz--); //apply increased z-index to <img>
    });

  z = max;

$('.carte-body').each(function () { //set the initial z-index's
        $(this).attr('style', 'z-index: '+z--); //apply increased z-index to <img>
        //$(this).css('z-index', z--); //apply increased z-index to <img>
      });

    z = max;
    zz = 100 + max;

  function turnOnView(target){
                target.css('display', 'block');
                  if( target.parent().attr('name') === "carte_entreprise" ){
                        $('#fleche_entreprise').children().last().attr("class", 'arrow');
                        $('#fleche_expert').children().last().attr("class", 'arrow bounce');
                        $('#fleche_junior').children().last().attr("class", 'arrow bounce');
                        $('#fleche_incubateur').children().last().attr("class", 'arrow bounce');

                    }else if( target.parent().attr('name') === "carte_junior" ){
                        $('#fleche_junior').children().last().attr("class", 'arrow');
                        $('#fleche_expert').children().last().attr("class", 'arrow bounce');
                        $('#fleche_entreprise').children().last().attr("class", 'arrow bounce');
                        $('#fleche_incubateur').children().last().attr("class", 'arrow bounce');
                    }else if( target.parent().attr('name') === "carte_expert" ){
                        $('#fleche_expert').children().last().attr("class", 'arrow');
                        $('#fleche_junior').children().last().attr("class", 'arrow bounce');
                        $('#fleche_entreprise').children().last().attr("class", 'arrow bounce');
                        $('#fleche_incubateur').children().last().attr("class", 'arrow bounce');

                    }else if( target.parent().attr('name') === "carte_incubateur" ){
                        $('#fleche_incubateur').children().last().attr("class", 'arrow');
                        $('#fleche_expert').children().last().attr("class", 'arrow bounce');
                        $('#fleche_entreprise').children().last().attr("class", 'arrow bounce');
                        $('#fleche_junior').children().last().attr("class", 'arrow bounce');
                    }


  }

 function animateheader(newZZindex, processZZindex, inDeCrease){
          $('.carte-header').each(function () { //process each image
                        console.log( "Trust index : "+$(this).attr('z-index')+" et Proces zzIndex : "+processZZindex);
                        if ($(this).css('z-index') == processZZindex) { //if its the image we need to process
                            if(inDeCrease == 1){
                                $(this).css('opacity', 1).
                                   css('z-index', newZZindex).
                                   animate({'opacity': 0.5}, 300).
                                   animate({'opacity': 0}, 500);
                              }else{
                                  $(this).css('opacity', 0).
                                   css('z-index', newZZindex).
                                   animate({'opacity': 0.5}, 300).
                                   animate({'opacity': 1}, 500);
                               }
                          }
                        else { //not the image we need to process, only in/de-crease z-index
                                 var val = parseInt($(this).attr('z-index')) + inDeCrease;
                                 console.log( "Trusty val : "+val+" et zz : "+zz);
                                  if ((parseInt($(this).css('z-index')) + inDeCrease) == zz){
                                      $(this).css('opacity', 0).
                                          css('z-index', parseInt($(this).css('z-index')) + inDeCrease).
                                          animate({'opacity': 0.5}, 700).
                                          animate({'opacity': 1}, 700);
                                       turnOnView($(this));
                                  }else{
                                      $(this).css('opacity', 0).css('z-index', parseInt($(this).css('z-index')) + inDeCrease);
                                  }
                        }
              });

  }

  function initCard(indice){

      current_head = zz;
        current_body = z;
        var new_pos = indice;
        var t = 0;
        var f = 0;
        var tab_body = [];
        var tab_header = [];

        $('.carte-body').each(function () { //set the initial z-index's
            tab_body[t++] = $(this);
          });

        $('.carte-header').each(function () { //set the initial z-index's
            tab_header[f++] = $(this);
          });

        for (var i = new_pos, max = tab_header.length; i < max; i++) {
            var tf_b = current_body--;
            var tf_h = current_head--;
            tab_body[i].css("z-index", (tf_b) );
            tab_header[i].css("z-index", (tf_h) );
        }

        for (var i = 0, max = new_pos; i < max; i++) {
            var tf_b = current_body--;
            var tf_h = current_head--;
            tab_body[i].css("z-index", (tf_b) );
            tab_header[i].css("z-index", (tf_h) );
        }
        tab_header[indice].css('opacity', 1);
        turnOnView(tab_header[indice]);
  }

    function swapFirstLast(isFirst) {
        if (inAnimation) return false; //if already swapping pictures just return
        else inAnimation = true; //set the flag that we process a image

        var processZindex, processZZindex, direction, newZindex, newZZindex, inDeCrease ; //change for previous or next image
        if (isFirst) {
          processZindex = z;
          processZZindex = zz;
          direction = '';
          newZindex = 1;
          newZZindex = middle + 1;
          inDeCrease = 1;
        } //set variables for "next" action
        else {
          processZindex = 1;
          processZZindex = middle + 1;
          direction = '-';
          newZindex = z;
          newZZindex = zz;
          inDeCrease = -1;
        } //set variables for "previous" action



            if(direction ==="-"){
              $('.carte-body').each(function () { //process each image
                      if ($(this).css('z-index') == processZindex) { //if its the image we need to process
                          if (newZindex === z){
                            turnOnView($(this));
                        }
                        if (window.matchMedia('(max-width: 768px)').matches) {
                               $(this).animate({
                                 'left': ( - (innerMargin*2 + overFlowWidth)) + 'px'
                            },
                            'slow', function () { //animate the img above/under the gallery (assuming all pictures are equal height)
                                $(this).css('z-index', (newZindex)) //set new z-index
                                .animate(
                                    {
                                     'left': (0) + 'px'
                                    },
                                    'slow',
                                    function () { //animate the image back to its original position
                                         inAnimation = false; //reset the flag
                                    }
                                );
                              });
                        } else {
                                $(this).animate({
                                 'left': (widthCardHeader - (innerMargin*2 + overFlowWidth)) + 'px'
                            },
                            'slow', function () { //animate the img above/under the gallery (assuming all pictures are equal height)
                                $(this).css('z-index', (newZindex)) //set new z-index
                                .animate(
                                    {
                                     'left': (widthCardHeader - innerMargin) + 'px'
                                    },
                                    'slow',
                                    function () { //animate the image back to its original position
                                         inAnimation = false; //reset the flag
                                    }
                                );
                              });
                        }


                      }
                      else { //not the image we need to process, only in/de-crease z-index

                          if (window.matchMedia('(max-width: 767px)').matches) {
                                if ((parseInt($(this).css('z-index')) + inDeCrease) === z) turnOnView($(this));
                                $(this).animate({
                                    'left': (0) + 'px'
                                  },
                                  'slow', function () { //make sure to wait swapping the z-index when image is above/under the gallery
                                    $(this).css('z-index', parseInt($(this).css('z-index')) + inDeCrease); //in/de-crease the z-index by one
                                  });
                            } else {
                                if ((parseInt($(this).css('z-index')) + inDeCrease) === z) turnOnView($(this));
                                $(this).animate({
                                    'left': (widthCardHeader - innerMargin) + 'px'
                                  },
                                  'slow', function () { //make sure to wait swapping the z-index when image is above/under the gallery
                                    $(this).css('z-index', parseInt($(this).css('z-index')) + inDeCrease); //in/de-crease the z-index by one
                                  });
                            }

                        }
                  });
                animateheader(newZZindex, processZZindex, inDeCrease);
            }else{
                $('.carte-body').each(function () { //process each image
                      if ($(this).css('z-index') == processZindex) { //if its the image we need to process
                            if (newZindex === z){
                                    turnOnView($(this));
                            }

                            if (window.matchMedia('(max-width: 768px)').matches) {
                                $(this).animate({
                                  //'left': ''+ direction + ($(this).width() - innerMargin -  overFlowWidth0) + 'px'
                                  'left': ((innerMargin /*+  overFlowWidth*/)) + 'px'
                                },
                                'slow', function () { //animate the img above/under the gallery (assuming all pictures are equal height)
                                    $(this).css('z-index', (newZindex)) //set new z-index
                                    .animate({
                                     'left': ( 1 ) + 'px'
                                    },

                                    'slow', function () { //animate the image back to its original position
                                         inAnimation = false; //reset the flag
                                     });
                                });

                            } else {
                                $(this).animate({
                                    //'left': ''+ direction + ($(this).width() - innerMargin -  overFlowWidth0) + 'px'
                                    'left': (widthCardHeader + (-innerMargin +  overFlowWidth)) + 'px'
                                  },
                                  'slow', function () { //animate the img above/under the gallery (assuming all pictures are equal height)
                                      $(this).css('z-index', (newZindex)) //set new z-index
                                      .animate({
                                       'left': (widthCardHeader - innerMargin) + 'px'
                                      },

                                      'slow', function () { //animate the image back to its original position
                                           inAnimation = false; //reset the flag
                                       });
                                  });

                            }


                      }else { //not the image we need to process, only in/de-crease z-index
                                if ((parseInt($(this).css('z-index')) + inDeCrease) === z) turnOnView($(this));


                        if (window.matchMedia('(max-width: 768px)').matches) {
                                $(this).animate({
                                    'left': ( 1 ) + 'px'
                                  },
                                  'slow', function () { //make sure to wait swapping the z-index when image is above/under the gallery
                                    $(this).css('z-index', parseInt($(this).css('z-index')) + inDeCrease); //in/de-crease the z-index by one
                                  });
                            } else {
                                $(this).animate({
                                    'left': (widthCardHeader - innerMargin) + 'px'
                                  },
                                  'slow', function () { //make sure to wait swapping the z-index when image is above/under the gallery
                                    $(this).css('z-index', parseInt($(this).css('z-index')) + inDeCrease); //in/de-crease the z-index by one
                                  });

                            }


                        }
                  });
                animateheader(newZZindex, processZZindex, inDeCrease);
    }
        return false; //don't follow the clicked link
  }

  $('#next a').click(function () {
        return swapFirstLast(true); //swap first image to last position
  });


    $('#prev a').click(function () {
      return swapFirstLast(false); //swap last image to first position
  });

    $('#fleche_entreprise').click(function () {
        initCard(0);
    });


    $('#fleche_expert').click(function () {
        initCard(4) ;
    });

    $('#fleche_junior').click(function () {
        initCard(6);
    });

    $('#fleche_incubateur').click(function () {
        initCard(8);
    });

});
