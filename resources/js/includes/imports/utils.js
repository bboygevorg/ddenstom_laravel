//click function
let slideEnd, fadeEnd = null;
const bodyEl = document.body;
const $header = document.querySelector('.header');

const elHeight = (element) => {
	return  parseFloat(window.getComputedStyle(element).height)
}

const getElement = (selector) => {

    const elem = document.querySelector(selector);

    const attachedElem = Object.assign(elem, {
        onClick: function(callback, ...args) {
            this.addEventListener('click', (e) => {
				callback(e,...args);
			});
        },
		onHover: function(callback, ...args) {
			this.addEventListener('mouseover', (e) => {
				callback(e,...args);
			});
		},
		unHover: function(callback, ...args) {
			this.addEventListener('mouseleave', (e) => {
				callback(e,...args);
			})
		},
		onChange: function(callback) {
			this.addEventListener('input', (e) => {
				callback(e);
			})
		}
    })
	return attachedElem;
}

const resetStyles = ($element, duration, position, display = null) => {
	if(slideEnd) {
		clearTimeout(slideEnd);
	}
	slideEnd = setTimeout(() => {
		$element.style.height = null;
		$element.style.overflow = null;
		$element.style.transition = null;
		if(!display) {
			$element.style.display = null;
			$element.removeAttribute('data-height');
		};
        if(position) {
            $element.style.position = null
        }
		clearTimeout(slideEnd);
	}, duration);
}

const slideDown = ($element, duration = 300, type = 'ease-in-out', blockType = 'block') => {
	$element.style.display = blockType;
	let blockHeight = $element.getAttribute('data-height') ? parseInt($element.getAttribute('data-height')) : parseFloat(window.getComputedStyle($element).height);
	if(!$element.getAttribute('data-height')) {
		$element.setAttribute('data-height', blockHeight);
	}
	let position = window.getComputedStyle($element).position == 'static' ? 'relative' : null;

	$element.style.height = 0;
	$element.style.transition = 'height ' + duration + 'ms ' + type; 
	position ? $element.style.position = position : '';
	$element.style.overflow = 'hidden';

	setTimeout(()=> {
		$element.style.height = blockHeight + 'px';
		resetStyles($element, duration, position, blockType);
	},0);
}

const slideUp = ($element, duration = 300, type = 'ease-in-out') => {
	let blockHeight = parseFloat(window.getComputedStyle($element).height);
	let position = window.getComputedStyle($element).position == 'static' ? 'relative' : null;
	
	$element.style.height = blockHeight + 'px';
	position ? $element.style.position = position : '';
	$element.style.overflow = 'hidden';
	$element.style.transition = 'height ' + duration + 'ms ' + type; 

	setTimeout(()=> {
		$element.style.height = 0 + 'px';
		resetStyles($element, duration, position);
		
	},0);
}

const finishFade = ($element, duration, $display = null) => {
	if(fadeEnd) {
		clearTimeout(fadeEnd);
	};
	fadeEnd = setTimeout(() => {
		$element.style.opacity = null;
		$element.style.transition = null;
		$element.style.overflow = null;
        if(!$display) {
            $element.style.display = null;
        }
		clearTimeout(fadeEnd);
	}, duration);
}

const fadeIn = ($element, duration = 300, type = 'ease-in-out', blockType = 'block') => {
	$element.style.display = blockType;
	// let position = window.getComputedStyle($element).position == 'static' ? 'relative' : null;

	$element.style.opacity = 0;
	$element.style.transition = 'opacity ' + duration + 'ms ' + type; 
	// position ? $element.style.position = position : '';
	$element.style.overflow = 'hidden';

	setTimeout(()=> {
		$element.style.opacity = 1;
		finishFade($element, duration, blockType);
	},0);
}

const fadeOut = ($element, duration = 300, type = 'ease-in-out') => {
	// let position = window.getComputedStyle($element).position == 'static' ? 'relative' : null;
	
	// position ? $element.style.position = position : '';
	$element.style.overflow = 'hidden';
	$element.style.transition = 'opacity ' + duration + 'ms ' + type; 

	setTimeout(()=> {
		$element.style.opacity = 0;
		finishFade($element, duration);
	},0);
}

const closeAllMenues = (evt) => {
	
	if(document.querySelectorAll('.drop_block.opened').length > 0 && !evt.target.closest('.drop_list')) {
		slideUp(document.querySelector('.drop_block.opened .drop_list'));
		document.querySelector('.drop_block.opened').classList.remove('opened');
	};

	if(bodyEl.classList.contains('search_opened') && !evt.target.closest('.search_block')) {
		bodyEl.classList.remove('search_opened')
	}
}

const comboHover = ($element, $block) => {
	const hoveredEl = getElement($element);
	const comboMouseOver = (e) => {
		if(e.target.tagName.toLowerCase() === 'a' || e.target.parentNode.tagName.toLowerCase() === 'a') {
			e.target.closest($block).classList.add('hovered');
		} else {
			comboMouseLeave();
		}
	}

	const comboMouseLeave = () => {
		if(document.querySelectorAll('.hovered').length > 0) {
			document.querySelectorAll($block).forEach((item) => {
				item.classList.remove('hovered');
			})
		}
	}

    hoveredEl.onHover(comboMouseOver);
    hoveredEl.unHover(comboMouseLeave);
}

const tabSwitch = (e, btnType = 'button') => {
	e.preventDefault();
	if(e.target.tagName.toLowerCase() === btnType && !e.target.classList.contains('selected')) {
		const tabBtn = e.target;
		const currentActive = tabBtn.parentNode.querySelector('.selected');
		const currentTab = tabBtn.closest('.tab_section').querySelector('.tab_block.selected');
		const tabId = tabBtn.getAttribute('data-tab');
		const newTab = document.querySelector(`.tab_block.${tabId}`);
		currentActive.classList.remove('selected');
		currentTab.classList.remove('selected');
		tabBtn.classList.add('selected');
		newTab.classList.add('selected');
		
	}
}

const checkFields = (e) => {
	if(e.target.tagName.toLowerCase() == 'input' || e.target.tagName.toLowerCase() == 'textarea') {
		const $field = e.target;
		if ($field.value) {
            $field.classList.add('filled')
			if( $field.closest('div').querySelectorAll('.individual_hint').length > 0) {
				$field.closest('div').querySelector('.individual_hint').style.display = 'block';
				$field.closest('div').querySelector('.standard_hint').style.display = 'none';
			}
            
        } else {
            $field.classList.remove('filled');
			if( $field.closest('div').querySelectorAll('.individual_hint').length > 0) {
				$field.closest('div').querySelector('.individual_hint').style.display = 'none';
            	$field.closest('div').querySelector('.standard_hint').style.display = 'block';
			}
        };
	}
}

const callPopup = (popupKey) => {
	let popupBlock = document.querySelector(`.${popupKey}_popup`);
	const popupTemplate = document.querySelector(`.${popupKey}_template`);

	if(popupBlock || popupTemplate) {
		let popupCreateTime = 0;
		if(!popupBlock) {
			
			popupCreateTime = 300;
			bodyEl.insertAdjacentHTML('beforeend', popupTemplate.innerHTML);
			popupBlock = document.querySelector(`.${popupKey}_popup`);
			popupTemplate.remove();
		};
		bodyEl.classList.add('popup_opened');
		setTimeout(()=> {
			popupBlock.classList.add('showed');
			const closeBtn = getElement('.showed .popup_container');
			closeBtn.onClick(closePopup);

			
		}, popupCreateTime)
	}
}

const openPopupByBtn = (e) => {
	const popupId = e.target.getAttribute('data-popup');
	callPopup(popupId);
}

const closePopup = (e) => {
	if(!e || e.target.classList.contains('popup_close')) {
		if(document.querySelectorAll('.popup_block.showed').length > 0) {
			bodyEl.classList.remove('popup_opened');
			document.querySelector('.popup_block.showed').classList.remove('showed');
		}
	}
}

const resizeTextarea = ($area) => {
	$area.setAttribute("style", "height:" + ($area.scrollHeight) + "px");
	$area.addEventListener("input", OnInput, false);

	function OnInput() {
		this.style.height = 0;
		this.style.height = (this.scrollHeight + 10)  + "px";
	}
}

//detecting document ready state
const docReady = (fn) => {
    if (document.readyState === "complete" || document.readyState === "interactive") {
        setTimeout(fn, 1);
    } else {
        document.addEventListener("DOMContentLoaded", fn);
    }
} 

const animateTexts = (scrollSize) => {
	const hiddenTitles = document.querySelectorAll('h2.section_title:not(.active)');
	if(hiddenTitles.length > 0) {
		hiddenTitles.forEach((title, i) => {
			if(scrollSize + window.innerHeight >= title.offsetTop + elHeight(title) + 100) {
				title.classList.add('active');
			}
		})
	}
}

const scrollPage = (animations) => {
	document.onscroll = () => {

        const scrollSize = window.scrollY;
        if(scrollSize > 50) {
            $header.classList.add('solid')
        } else {
			$header.classList.remove('solid')
		};
		if(animations) {
			animations(scrollSize);
		};

		animateTexts(scrollSize);
    };

	document.dispatchEvent(new Event('scroll'));
	
}

// const initMap = ($map, deviceType) => {
// 	let myMap = null;
// 	let mapScript = document.createElement('script');
//     let mapKey = $map.getAttribute('data-key').length > 0 ?  $map.getAttribute('data-key') : '';
// 	mapScript.src = `https://api-maps.yandex.ru/2.1/?apikey=${mapKey}&lang=ru_RU`;
// 	if($map.parentNode.querySelectorAll('script').length < 1) {
// 		$map.parentNode.insertBefore(mapScript,  $map.parentNode.firstElementChild);
// 	}
// 	let mapBlock = $map.getAttribute('id').replace('#', '');
// 	let _coords = [$map.getAttribute('data-coords').split(',')[0] * 1, $map.getAttribute('data-coords').split(',')[1] * 1];
// 	let markerImage = $map.getAttribute('data-markerimage') ? $map.getAttribute('data-markerimage') : null;
// 	let markerSize = $map.getAttribute('data-markersize') ? [$map.getAttribute('data-markersize').split(',')[0] * 1, $map.getAttribute('data-markersize').split(',')[1] * 1] : [60, 60];
// 	let markerOffset = $map.getAttribute('data-markersize') ? [-$map.getAttribute('data-markersize').split(',')[0] * 0.5, -$map.getAttribute('data-markersize').split(',')[1] * 0.5] : [-30, -30];
// 	let defMarker = $map.getAttribute('data-defmarker') ? $map.getAttribute('data-defmarker') : '';
// 	let defMarkerColor = $map.getAttribute('data-defmarkercolor') ? $map.getAttribute('data-defmarkercolor') : "yellow";
// 	let mapZoom = $map.getAttribute('data-zoom') ? $map.getAttribute('data-zoom') : 16;
// 	let address = $map.getAttribute('data-address') ? $map.getAttribute('data-address') : null;
// 	let $marker = markerImage ? {
// 		iconLayout: 'default#image',
// 		iconImageHref: markerImage,
// 		iconImageSize: markerSize,
// 		iconImageOffset: markerOffset
// 	} : {
// 		iconColor: defMarkerColor,
// 		preset: defMarker,
// 	};

// 	mapScript.addEventListener('load', () => {
// 		ymaps.ready(function () {
// 			myMap = new ymaps.Map(mapBlock, {
// 				center: _coords,
// 				zoom: mapZoom,
// 				controls: []
// 			});
	
// 			if (deviceType) {
// 				myMap.behaviors.disable('drag');
// 			} else {
// 				myMap.behaviors.disable('scrollZoom');
// 			}
	
// 			let placemark = new ymaps.Placemark(myMap.getCenter(), {}, $marker);
// 			myMap.geoObjects.add(placemark);
	
// 			const routBtn = document.querySelector('.root_btn');
// 			routBtn.addEventListener('click',() => {
// 				myMap.controls.add('routePanelControl');
// 				let control = myMap.controls.get('routePanelControl');
// 				const endPoint = address ? address : _coords;
// 				control.routePanel.state.set({
// 					type: 'masstransit',
// 					fromEnabled: true,
// 					toEnabled: false,
// 					to: endPoint
// 				});
			
// 				control.routePanel.options.set({
// 					allowSwitch: true,
// 					reverseGeocoding: true,
// 					types: { masstransit: true, pedestrian: true, taxi: true }
// 				});
// 			});
// 		})
// 	})

	
// }


export {
	resetStyles,
	slideDown,
	slideUp,
	fadeIn,
	fadeOut,
	getElement,
	docReady,
	comboHover,
	closeAllMenues,
	tabSwitch,
	callPopup,
	openPopupByBtn,
	closePopup,
	checkFields,
	scrollPage,
	// initMap,
	elHeight
}