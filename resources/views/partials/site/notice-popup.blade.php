@if ($popupNotice)
    <dialog
        data-notice-popup
        aria-labelledby="notice-popup-title"
        @if ($popupNotice->tr('body')) aria-describedby="notice-popup-description" @endif
        class="notice-popup-dialog relative m-auto max-h-[calc(100dvh-1rem)] w-[calc(100%-1rem)] max-w-4xl overflow-visible rounded-2xl border-0 bg-transparent p-0 shadow-2xl backdrop:bg-slate-950/70 sm:max-h-[calc(100dvh-2rem)] sm:w-[calc(100%-2rem)]"
    >
        <button
            type="button"
            data-notice-popup-close
            aria-label="Close notice"
            class="notice-popup-close absolute right-2 top-2 z-10 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white text-2xl font-bold leading-none text-slate-800 shadow-lg hover:bg-brand-50 hover:text-brand-800 focus-visible:outline-2 focus-visible:outline-brand-700 sm:right-3 sm:top-3"
        >&times;</button>

        <div class="notice-popup-scroll max-h-[calc(100dvh-1rem)] overflow-y-auto rounded-2xl sm:max-h-[calc(100dvh-2rem)]">
            <x-notice-design
                :title="$popupNotice->title()"
                :body="$popupNotice->tr('body')"
                :image="$popupNotice->image ? public_url($popupNotice->image) : null"
                :notice-logo="$popupNotice->notice_logo"
                :cooperative-name="$popupNotice->cooperative_name"
                :cooperative-tagline="$popupNotice->cooperative_tagline"
                :header-text="$popupNotice->header_text"
                :signature-name="$popupNotice->signature_name"
                :signature-designation="$popupNotice->signature_designation"
                :footer-text="$popupNotice->footer_text"
                :contact-address="$popupNotice->contact_address"
                :contact-phone="$popupNotice->contact_phone"
                :contact-email="$popupNotice->contact_email"
                :contact-website="$popupNotice->contact_website"
                title-id="notice-popup-title"
                body-id="notice-popup-description"
            />
        </div>
    </dialog>
@endif
