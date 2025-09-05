<div
    class="modal animate__animated animate__bounceInUp"
    id="gallery-modal"
    tabindex="-1"
    aria-hidden="true"
    wire:ignore.self
>
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel5">تصاویر پروژه (<span id="txt_title"></span>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="swiper" id="swiper-3d-flip-effect" wire:ignore>
                    <div class="swiper-wrapper" id="swiper_container"></div>

                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next swiper-button-black custom-icon"></div>
                    <div class="swiper-button-prev swiper-button-black custom-icon"></div>
                </div>

            </div>
        </div>
    </div>
</div>
