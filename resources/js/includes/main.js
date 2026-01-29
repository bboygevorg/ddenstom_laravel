import { activateMenu } from "./imports/header.js";
import { closeAllMenues, getElement, tabSwitch } from "./imports/utils.js";

const body = getElement('body'); //body
const html = getElement('html'); //html

const $mobileSize = 1024; 

//web/touch detect function
const isTouchDevice = () => {
	return 'ontouchstart' in document.documentElement;
};

//viewport meta change function for ios devices during touch and focusout fields with small font sizes
const changeIosMeta = () => {
	const fields = document.querySelectorAll('input, textarea');
	if(body.classList.contains('ios_device') && fields.length > 0) {
		
		const viewPortMeta = document.querySelector('meta[name="viewport"]'); //viewport meta
		const standardMeta = "width=device-width, initial-scale=1.0, minimum-scale=1.0, viewport-fit=cover"; //viewport meta content standard value
		const unScaleMeta = "width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0, viewport-fit=cover"; //viewport meta content unscaleable value for ios devices with fields with small font sizes
		let metaChange = false; //meta content value change indicator

		fields.forEach((field) => {
			const fieldFontSize = parseFloat(window.getComputedStyle(field).fontSize);
			if (fieldFontSize < 16) {
				field.addEventListener('touchstart', () => {
					viewPortMeta.content = unScaleMeta;
					metaChange = true;
				});
			}
		})  

		fields.forEach((field) => {
			field.addEventListener('focusout', () => {
				if(metaChange) {
					viewPortMeta.content = standardMeta;
					metaChange = false;
				}
			})
		})
	}
}

// device type and ios detect function;
const detectDevice = () => {

	//detect ios device or not
	if(navigator.userAgent.search("Safari") >= 0 && navigator.userAgent.search("Chrome") < 0) {
		body.classList.add('ios_device');       
	};	 

	//detect touch device or not
	if(isTouchDevice()) {
		html.classList.add('touch');

		changeIosMeta();
		
	} else {
		html.classList.add('web');
	}
}

//device call posibillity detect function
const detectCallPosibillity = () => {
	const phoneLink = document.querySelectorAll('[href*="tel:"]');
	if(phoneLink.length > 0 && !/Android|iPhone|iPad|iPod|BlackBerry|BB|PlayBook|IEMobile|Windows Phone|Kindle|Silk|Opera Mini/i.test(navigator.userAgent)) {
		phoneLink.forEach((link,index) => {
			link.removeAttribute('href');
		})
	}
}

const detectContentHeight = () => {
	const $header = document.querySelectorAll('.header').length > 0 ? document.querySelector('.header') : null;
	const $footer = document.querySelectorAll('.footer').length > 0 ? document.querySelector('.footer') : null;
	const staticHeader = $header && window.getComputedStyle($header).position != 'fixed' ? true : false;
	const footerHeight = $footer ? parseFloat(window.getComputedStyle($footer).height) : 0;
	const headerHeight = staticHeader ? parseFloat(window.getComputedStyle($header).height) : 0;
	
	const freeSpace = window.innerHeight - Math.round(footerHeight) - Math.round(headerHeight) - 1;
	if (freeSpace > 0) {
		document.querySelector('.content').style.minHeight = freeSpace + 'px';
	} else {
		document.querySelector('.content').style.minHeight = null;
	};
	if($footer) {
		document.querySelector('.footer').style.opacity = 1;
	}
	
}

const toggleSearch = (evt) => {
	const $searchBlock = document.querySelector('.search_block');
	const $searchInput = $searchBlock.querySelector('input');
	const focusTime = window.innerWidth > 1024 && window.innerWidth < 1281 || window.innerWidth < 769 ? 500 : 0;
	const collapsable =  window.innerWidth > 1024 && window.innerWidth < 1281 || window.innerWidth < 769 ? true : false;
	if(!body.classList.contains('search_opened') && collapsable) {
		evt.preventDefault();
		closeAllMenues(evt);
		evt.stopPropagation();
		setTimeout(()=>{
			if(body.classList.contains('search_opened')) {
				$searchInput.focus();
			}
		},focusTime)
		body.classList.add('search_opened');
		
	} else if(!$searchInput.value) {
		$searchInput.focus();
		evt.preventDefault();
	} else {
		evt.stopPropagation();
	}
}

//group all global functions in one function for exporting
const initGlobalFunctions = () => {
	detectDevice();
	detectCallPosibillity();

	activateMenu(isTouchDevice(), $mobileSize, body);

	body.onClick(closeAllMenues);

	document.querySelector('.search_btn').addEventListener('click', toggleSearch);
}

export {
	initGlobalFunctions,
	detectContentHeight,
	isTouchDevice
}