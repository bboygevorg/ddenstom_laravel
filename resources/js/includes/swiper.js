/**
 * Swiper
 */
 import Swiper, {
    Navigation,
    Pagination,
    Autoplay,
    Parallax,
    EffectFade,
} from 'swiper';
Swiper.use([Navigation, Pagination, Autoplay, Parallax, EffectFade]);
window.Swiper = Swiper;