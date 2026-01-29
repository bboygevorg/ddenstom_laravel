import { closeAllMenues, getElement, slideDown, slideUp, fadeIn, fadeOut } from "./utils.js";

const activateMenu = (deviceType, deviceSize, body) => {
    const menu = getElement('.main_menu');
    const menuBlock = document.querySelector('.menu_block');
    let openedSubs, menuDelayTime = null;
    const burgerBtn = document.querySelector('.menu_btn');
    const subItems = document.querySelectorAll('.submenu_btn');
    const subItemsLength = subItems.length;
    
    const closeOpenedSubs = ($sub) => {
        for (let i = 0; i < $sub.length; i++) {
            $sub[i].classList.remove('opened');
        }
    }

    const mouseLeaveItem = (e) => {

        let current = e.target;
        if(!deviceType && current.parentNode.querySelectorAll('.hovered').length > 0) {
            for(let i = 0; i < current.parentNode.querySelectorAll('.hovered').length; i++) {
                current.parentNode.querySelectorAll('.hovered')[i].classList.remove('hovered');
            }
      
        }      
    }

    if(deviceType) {
        const allText = menu.getAttribute('data-all');
        subItems.forEach((sub, i) => {
           
            if(sub.getAttribute('href').length > 0) {
                let subHref = sub.getAttribute('href');
                let subText = sub.innerHTML;
                let subElement = document.createElement('li');
                let subElementInner = document.createElement('a');
                subElementInner.setAttribute('href', subHref);
                subElementInner.innerHTML = allText + ' ' + subText;
                subElement.appendChild(subElementInner);
                sub.closest('li').querySelector('.submenu_list').appendChild(subElement);
                sub.setAttribute('href', '');
            }
        })
    }

    const togglemobileMenu = () => {
        if (body.classList.contains('menu_opened')) {
            body.classList.remove('menu_opened');
           
        } else {
            openedSubs = menu.querySelectorAll('.opened').length > 0 ? menu.querySelectorAll('.opened') : null;
            if(openedSubs) {
                closeOpenedSubs(openedSubs);
                openedSubs = null;
            }
            menuBlock.scrollTop = 0;
            setTimeout(() => {
                body.classList.add('menu_opened');
            }, 1);
            
        }
    };

    const openSubWithClick = (evt) => {
        if(evt.target.classList.contains('submenu_btn')) { 
            if(evt.target.getAttribute('href').length < 2) {
                evt.preventDefault();
            }
            
            const subBtn = evt.target;
            const subParent = subBtn.closest('li');
            const parentList = subBtn.closest('ul');
            
            if(deviceType && window.innerWidth > deviceSize) {
                evt.preventDefault();
                evt.stopPropagation();
                if (subParent.classList.contains('opened')) {
                    openedSubs = subParent.querySelectorAll('.opened').length > 0 ? subParent.querySelectorAll('.opened') : null;
                    if(openedSubs) {
                        closeOpenedSubs(openedSubs);
                    };
                    subParent.classList.remove('opened');
                } else {
                    openedSubs = parentList.querySelectorAll('.opened').length > 0 ? parentList.querySelectorAll('.opened') : null;
                    if(openedSubs) {
                        closeOpenedSubs(openedSubs);
                    };
                    
                    subParent.classList.add('opened');
                    openedSubs = menu.querySelectorAll('.opened');
                    
                    
                }
            } else if (window.innerWidth <= deviceSize) {
                if (subParent.classList.contains('opened')) {
                    subParent.classList.remove('opened');
                    subParent.querySelector('.opened').classList.remove('opened');
                    
                } else {
                    // if(parentList.querySelectorAll('.opened').length > 0) {
                    //     closeOpenedSubs(parentList.querySelectorAll('.opened'))
                    // };

                    subParent.classList.add('opened');
        
                }
            }
        }
    }

    const openSubWithHover = (evt) => {
       
        if(evt.target.classList.contains('submenu_btn')) {
            if (!deviceType && window.innerWidth > deviceSize) {
                if(menuDelayTime) {
                    clearTimeout(menuDelayTime);
                };
                let subBtn = evt.target;
                let subParent = subBtn.closest('li');
                subParent.classList.add('hovered');
                menuDelayTime = setTimeout(() =>{
                    if (subParent.classList.contains('hovered')) {
                        subParent.classList.add('opened');
                        subParent.querySelector('.submenu_list').scrollTop = 0;
                    }
                },300)
            };
        } 
    }

    if (!deviceType && window.innerWidth > deviceSize) {

        for(let i = 0; i < subItemsLength; i++) {
            subItems[i].closest('li').addEventListener('mouseleave', (e) => {
                if(subItems[i].closest('li').classList.contains('opened')) {
                    subItems[i].closest('li').classList.remove('opened');
                }
            })
        };
    }
    
    if(deviceType && window.innerWidth > deviceSize) {
        document.body.addEventListener('click',(e)=> {
            if (!e.target.classList.contains('submenu_list') && !e.target.parentNode.classList.contains('submenu_list') && !e.target.classList.contains('opened') && menu.querySelectorAll('.opened').length > 0) {
                closeOpenedSubs(menu.querySelectorAll('.opened'));
            }
        })
    }

    burgerBtn.addEventListener('click', togglemobileMenu);
    menu.onClick(openSubWithClick);
    menu.onHover(openSubWithHover);
    menu.onHover(mouseLeaveItem);

}

export {
    activateMenu
}