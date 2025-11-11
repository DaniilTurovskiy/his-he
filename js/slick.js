$('.slick-slider').each(function (){
    $(this).slick({
            appendArrows: $(this).next('.arrow-container'),
            prevArrow:'<svg class="slick-prev" xmlns="http://www.w3.org/2000/svg" style="transform: rotateZ(90deg);" width="18.72" height="11.481" viewBox="0 0 18.72 11.481"><defs><style></style></defs><g transform="translate(17.659 1.061) rotate(90)"><path fill="none" stroke="#616096" stroke-width="3px" d="M0,0,8.3,8.3,16.6,0" transform="translate(0 16.599) rotate(-90)"/></g></svg>',
            nextArrow:'<svg class="slick-next" xmlns="http://www.w3.org/2000/svg" style="transform: rotateZ(270deg);" width="18.72" height="11.481" viewBox="0 0 18.72 11.481"><defs><style></style></defs><g transform="translate(17.659 1.061) rotate(90)"><path fill="none" stroke="#616096" stroke-width="3px" d="M0,0,8.3,8.3,16.6,0" transform="translate(0 16.599) rotate(-90)"/></g></svg>',
        }
    );
})

