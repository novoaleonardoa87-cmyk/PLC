// Import custom styles ✨
import '../css/main.scss';
import '../css/utilities.scss';
import SimpleLightbox from "simplelightbox";

(function ($) {

  $('.c-slider').slick({
    infinite: true,
    mobileFirst: true,
    arrows: true,
    dots: true,
    autoplay: true,
    autoplaySpeed: 4000
  });

  $('.c-news__category').slick({
    infinite: false,
    mobileFirst: true,
    arrows: true,
    dots: true
  });
  
  $('.c-calendar__items').slick({
    infinite: false,
    mobileFirst: true,
    arrows: true,
    dots: false
  });

  $('.c-gallery__slider').slick({
    infinite: false,
    mobileFirst: true,
    arrows: false,
    dots: false,
    adaptiveHeight: true,
    responsive: [
      {
        breakpoint: 768,
        settings: {
          adaptiveHeight: false,
          arrows: true,
        }
      }
    ]
  });

  if( $(window).width() > 1100 ) {
    $('body').on('mouseover', '.c-header__main .nav-item.dropdown', function() {
      $('.c-header__main .nav-item.dropdown').removeClass('active')
      $(this).addClass('active')
    })
    $('body').on('mouseout', '.c-header__main .nav-item.dropdown', function() {
      $('.c-header__main .nav-item.dropdown').removeClass('active')
    })
    $('.c-header__main .nav-item.dropdown').removeClass('active')
  }

  //tabs
  $('.c-tabs__nav a').click(function () {
    $('.c-tabs__content--item, .c-tabs__nav a').removeClass('active')
    const tab = $(this).attr('tab')
    $(this).addClass('active')
    $('.c-tabs__content--item').each(function() {
      if($(this).attr('tabindex') === tab) {
        $(this).addClass('active')
      }
    })
  })

  //request service
  $('.js-form-item-field-objetivo-proposito-0-value').before('<h4>Objetivo/propósito</h4>')
  $('.field--name-title').before('<h4>Acción solicitada</h4>')
  $('.field--name-field-documentos').before('<h4>Documentos soporte</h4>')
  $('.field--name-field-entidad').before('<h4>Identificación de la entidad</h4>')
  
  //charts
  $(window).on('load', function() {
    const google = window.google
    const drawChart = () => {
  
      // var data = new google.visualization.DataTable();
      // data.addColumn('string', 'Topping');
      // data.addColumn('number', 'Slices');
      // data.addRows([
      //   ['Nivel 1', 45.5],
      //   ['Nivel 2', 18.2],
      //   ['Nivel 3', 36.4]
      // ]);
      var data = google.visualization.arrayToDataTable([
        ['nivel', 'value'],
        ['Nivel 1', 45.5],
        ['Nivel 2', 18.2],
        ['Nivel 3', 36.4]
      ]);
      var options = {
        'width':467, 
        'height':220,
        chartArea: {
          left:0,top:0,width:'70%',height:'100%'
        }
      };
      var chart = new google.visualization.PieChart(document.getElementById('entidad_nivel'));
      chart.draw(data, options);

      var data2 = google.visualization.arrayToDataTable([
        ['', 'Territorial', 'Nacional'],
        ['Nivel 1', 0, 2],
        ['Nivel 2', 0, 1],
        ['Nivel 3', 1, 2],
      ]);


 
      var options2 = {'width': 400, 'height':200};

      var chart2 = new google.charts.Bar(document.getElementById('orden_nivel'));

      chart2.draw(data2, google.charts.Bar.convertOptions(options2));
    }
    if($('.path-dia-dia-lenguaje').length) {
      google.charts.load('current', {'packages':['corechart', 'bar']});
      google.charts.setOnLoadCallback(drawChart);
    }
  })
  
  //gallery
  $(window).on('load', function() {
    new SimpleLightbox('.gallery-box a', { nav: true });
  })

  //search
  function onSearch(val='') {
    const value = this ? $(this).val() : val
    console.log('val', value)
    if(value)
      window.location.href = `/buscador?key=${value}`
  }
  $('body').on('focusout', '.e-search', onSearch)
  $('body').on('keyup', '.e-search', function(e){
    if(e.keyCode == 13)
    {
      onSearch($(this).val())
    }
  });

  //accesibility
  $(window).on('load', function() {
    const google = window.google
    new google.translate.TranslateElement({pageLanguage: 'es', includedLanguages: 'es,en,fr,de,pt,zh-TW', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');

    $('.translate').click(function() {
      if($('#google_translate_element').is(':visible'))
        $('#google_translate_element').hide()
      else
        $('#google_translate_element').show()
    })

    //font
    $('body').on('click', '.font-biggeer', function() {
      $('a, p, h1, h2, h3, h4, span').each(function() {
        const size = parseInt($(this).css('font-size'))
        $(this).attr('style', `font-size: ${size+1}px!important`)
      })
    })
    $('body').on('click', '.font-smaller', function() {
      $('a, p, h1, h2, h3, h4, span').each(function() {
        const size = parseInt($(this).css('font-size'))
        $(this).attr('style', `font-size: ${size-0.5}px!important`)
      })
    })

    //contrast
    $('.contrast').click(function() {
      if($('body').hasClass('contrast'))
        $('body').removeClass('contrast')
      else
        $('body').addClass('contrast')
    })


  })

})(jQuery, Drupal);






// ⛔ DON'T DELETE NEXT LINES!
// Accept HMR as per: https://webpack.js.org/api/hot-module-replacement#accept
if (module.hot) {
  module.hot.accept();
}
