import { getElement, docReady, checkFields, scrollPage,  elHeight, slideUp, slideDown } from "./imports/utils.js";
import { validateInputs } from "./imports/validator.js";
import { initGlobalFunctions, detectContentHeight } from "./main.js";

const toggleBtn = document.querySelectorAll('.pricelist_section .toggle_btn').length > 0 ? getElement('.pricelist_section') : null;

const docsSliderOptions = {
    speed: 500,
    loop: true,
    slidesPerView: 1.4,
    navigation: {
        nextEl: ".swiper-next",
        prevEl: ".swiper-prev",
    },
    breakpoints: {
        576: {
            slidesPerView: 2,
        },
        769: {
            slidesPerView: 3,
        },
        1025: {
            slidesPerView: 4,
        },
    },
}

const equipmentsSliderOptions = {
    speed: 500,
    loop: true,
    slidesPerView: 1.4,
    navigation: {
        nextEl: ".swiper-next",
        prevEl: ".swiper-prev",
    },
    breakpoints: {
        576: {
            slidesPerView: 2,
        },
        769: {
            slidesPerView: 3,
        },
        1025: {
            slidesPerView: 4,
        },
    },
}

const gallerySliderOptions = {
    speed: 500,
    loop: true,
    slidesPerView: 1.4,
    navigation: {
        nextEl: ".swiper-next",
        prevEl: ".swiper-prev",
    },
    breakpoints: {
        576: {
            slidesPerView: 2,
        },
        769: {
            slidesPerView: 3,
        },
        1025: {
            slidesPerView: 4,
        },
    },
};

const partnersSliderOptions = {
    speed: 500,
    loop: true,
    slidesPerView: 2,
    autoplay: true,
    breakpoints: {
        576: {
            slidesPerView: 3,
        },
        769: {
            slidesPerView: 4,
        },
        1025: {
            slidesPerView: 5,
        },
        1281: {
            slidesPerView: 6,
        },
    },
}

const initSlider = ($slider, scrollSize, $sliderOptions) => {
    if(document.querySelectorAll($slider + ' .swiper-wrapper').length > 0 && !document.querySelector($slider).classList.contains('swiper-initialized')) {
        const $sliderEl = document.querySelector($slider);
        const $wrapperEl = $sliderEl.querySelector('.swiper-wrapper');
        const initPosition = $wrapperEl.offsetTop + elHeight($wrapperEl) / 2;

        if(scrollSize + window.innerHeight >= initPosition) {
            new Swiper($sliderEl, $sliderOptions);
        } 
    }
}

const animateCount = (element, start, end, finish, duration) => {
    let current = start,
    range = end - start,
    increment = end > start ? 1 : -1,
    // step = Math.max(5, Math.floor(duration / range));
    step = Math.abs(Math.floor(duration / range)),
    timer = setInterval(() => {
        current += increment;
        element.textContent = current;
        if (current == end) {
            clearInterval(timer);
            element.textContent = finish;
        }
    }, step);
}

const moveToTarget = (target, duration) => {
    let moveSize = document.body.classList.contains('ios_device') ? 50 : 25;
    let start = window.scrollY;
    let newSize = window.scrollY;
    let end = document.querySelector(target).offsetTop - elHeight(document.querySelector('.header'));
    let range = end - start;
    let increment = end > start ? moveSize : -moveSize;
    let step = Math.abs(Math.floor(duration / range));
    let timer = setInterval(() => {
        
        if (increment > 0 && newSize < end - 5 || increment < 0 && newSize > end + 5) {
            newSize += increment;
            window.scrollTo({top: newSize});
        } else {
            clearInterval(timer);
        }
    }, step);
}

const animateStats = (scrollSize) => {
    document.querySelectorAll('.stats_list li').forEach((item, i) => {
        if(!item.classList.contains('counted') && scrollSize + window.innerHeight >= item.offsetTop + elHeight(item)/2) {
            item.classList.add('counted');
            const block = item.querySelector('.stat_count');
            const start = parseInt(block.getAttribute('data-start'));
            const end = parseInt(block.getAttribute('data-count'));
            const finish = block.getAttribute('data-finish');
            
            animateCount(block, start, end, finish, 2000);
        }
    })
}

const animateList = (list, item, scrollSize) => {
    if(scrollSize + window.innerHeight >= list.offsetTop + 0.5 * elHeight(list.querySelector(item))) {
        list.querySelectorAll(item).forEach((item, i) => {
            
            setTimeout(() => {
                item.classList.add('showed');
            }, i * 200)
        });
        list.classList.add('showed');
    }

}

const addHomeScrollEvents = (scrollSize) => {
    initSlider('.doctors_slider', scrollSize, docsSliderOptions);
    initSlider('.equipments_slider', scrollSize, equipmentsSliderOptions);
    initSlider('.gallery_list', scrollSize, gallerySliderOptions);
    initSlider('.partners_slider', scrollSize, partnersSliderOptions);
    // if(document.querySelectorAll('.map_block').length > 0 && scrollSize + window.innerHeight > document.querySelector('.map_block').offsetTop + 50 && document.querySelectorAll('ymap').length < 1) {
    //     initMap(document.querySelector('#map'), isTouchDevice());
    // };

    if(document.querySelectorAll('.stats_list li').length > document.querySelectorAll('.stats_list li.counted').length) {
        animateStats(scrollSize);
    }

    if(document.querySelectorAll('.services_list').length > 0 && !document.querySelector('.services_list').classList.contains('showed')) {
        animateList(document.querySelector('.services_list'), 'li', scrollSize);
    }

    if(document.querySelectorAll('.doctors_section').length > 0 && !document.querySelector('.doctors_section').classList.contains('showed')) {
        animateList(document.querySelector('.doctors_section'), '.doctor_block', scrollSize);
    }

    if(document.querySelectorAll('.property_section').length > 0 && !document.querySelector('.property_section').classList.contains('showed')) {
        animateList(document.querySelector('.property_section'), '.equipment_block', scrollSize);
    }

    if(document.querySelectorAll('.contact_form').length > 0 && !document.querySelector('.contact_form').classList.contains('showed')) {
        animateList(document.querySelector('.contact_form form'), '.field_block', scrollSize);
    }

    if(document.querySelectorAll('.contacts_list').length > 0 && !document.querySelector('.contacts_list').classList.contains('showed')) {
        animateList(document.querySelector('.contacts_list'), 'li', scrollSize);
    }

    if(document.querySelectorAll('.contacts_section .socials_list').length > 0 && !document.querySelector('.contacts_section .socials_list').classList.contains('showed')) {
        animateList(document.querySelector('.contacts_section .socials_list'), 'li', scrollSize);
    }

    if(document.querySelectorAll('.gallery_list').length > 0 && !document.querySelector('.gallery_list').classList.contains('showed')) {
        animateList(document.querySelector('.gallery_list'), 'a', scrollSize);
    }

    if(document.querySelectorAll('.pricelist_section').length > 0 && !document.querySelector('.pricelist_section').classList.contains('showed')) {
        animateList(document.querySelector('.pricelist_section'), 'li', scrollSize);
    }

    if(document.querySelectorAll('.partners_section').length > 0 && !document.querySelector('.partners_section').classList.contains('showed')) {
        animateList(document.querySelector('.partners_section'), '.partner_block', scrollSize);
    }

    if(document.querySelectorAll('.interesting_info').length > 0 && !document.querySelector('.interesting_info').classList.contains('showed')) {
        animateList(document.querySelector('.interesting_info'), 'li', scrollSize);
    }

    if(document.querySelectorAll('.docs_list').length > 0 && !document.querySelector('.docs_list').classList.contains('showed')) {
        animateList(document.querySelector('.docs_list'), 'li', scrollSize);
    }

    if(document.querySelectorAll('.back_to_top').length > 0) {
        if(scrollSize >= 1.5 * window.innerHeight) {
            document.querySelector('.back_to_top').classList.add('active')
        } else {
            document.querySelector('.back_to_top').classList.remove('active')
        }
    }
   
}

const toggleDropPriceList = (e) => {
    if(e.target.classList.contains('toggle_btn')) {
        const dropParent = e.target.closest('.list_group');
        const dropElement = dropParent.querySelector('.group_inner');
        if(!dropParent.classList.contains('opened')) {
            dropParent.classList.add('opened');
            slideDown(dropElement);
        } else {
            dropParent.classList.remove('opened');
            slideUp(dropElement);
        }
    }
}

const removeMessage = (e) => {
    if(e.target.classList.contains('message_remove')) {
        e.target.closest('.message_block').remove();
    }
}

//call document ready function and init all in ready
docReady(() => {
    //global functions for all pages from main.js file
	initGlobalFunctions();
    
})

//detect window load state and call functions 
window.addEventListener('load', () => {
    if(document.querySelectorAll('.sub_services .services_list').length > 0) {
        const $gridEl = document.querySelector('.sub_services .services_list');
        let msnry = new Masonry( $gridEl, {
            // options
            itemSelector: '.sub_services .services_list > li',
            percentPosition: true,
          });
    }
    detectContentHeight();

	window.addEventListener('resize', () => {
		detectContentHeight();
	});

    document.body.classList.add('loaded');
    setTimeout(() => {
        document.querySelector('.page_loader').remove();
    }, 500);

	const mainSlides = document.querySelectorAll('.main_slider .swiper-slide').length > 1 ? true : false;
    if(mainSlides) {
        const mainSlider = document.querySelector('.main_slider');
        new Swiper(mainSlider, {
            effect: 'fade',
            speed: 100,
			loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.slider_dots',
                clickable: true,
            },
        })
    };

    if(document.querySelectorAll('.contact_form form').length > 0) {
        const $form = getElement('.contact_form form');
        $form.onChange(checkFields);
        $form.addEventListener('submit', function(e) {
					
            const checkValid = validateInputs($form);
            if(checkValid){
                if(typeof(submitCallback) == 'function') {
                    submitCallback();
                    
                }
                return false;
            }else{
                e.preventDefault();
            }
        });
    };

    scrollPage(addHomeScrollEvents);
    
   document.querySelectorAll('.contact_btn').forEach((btn, i) => {
        btn.addEventListener('click',  () => {
            moveToTarget('.contact_form', 700)
        })
   });

   if(document.querySelectorAll('[data-fancybox]').length > 0) {
        Fancybox.bind("[data-fancybox]");
   };

    if(document.querySelectorAll('.back_to_top').length > 0) {
        document.querySelector('.back_to_top').addEventListener('click',  () => {
            moveToTarget('body', 700)
        })
    };

    if(toggleBtn) {
        toggleBtn.onClick(toggleDropPriceList);
        document.querySelector('.toggle_btn').click();  
    };

    if(document.querySelectorAll('.page_messages').length > 0) {
        const $messageRemove = getElement('.page_messages');
        $messageRemove.onClick(removeMessage);
    }
});