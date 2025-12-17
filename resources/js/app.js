import 'flowbite';
import { Modal } from 'flowbite';

try {

    if (typeof popup_modal !== 'undefined' && typeof id_modal !== 'undefined') {
        const $targetEl = document.getElementById(popup_modal);
        const options = {
            backdrop: 'static',
        };
        const modal = new Modal($targetEl, options);

        modal.show();

        document.getElementById(id_modal).addEventListener("click", function () {
            modal.hide();
        });
    }

    const formGroups = document.querySelectorAll(".form-group");

    const addEventListenerToElements = (elements) => {
        elements.forEach(element => {
            element.addEventListener("input", () => {
                element.classList.remove("border-rose-500");
                const errorMessage = element.parentElement.querySelector(".error-message");
                if (errorMessage) {
                    errorMessage.remove();
                }
                const errorInFlex = element.parentElement.querySelector("input");
                if (errorInFlex) {
                    errorInFlex.classList.remove("border-rose-500");
                }
            });
        });
    }

    formGroups.forEach(formGroup => {
        const inputElement = formGroup.querySelector("input, textarea, select, .form-password");
        if (inputElement) {
            addEventListenerToElements([inputElement]);
        }
    });

    document.getElementById('phone').addEventListener("keypress", function (event) {
        if (!/^\d*$/.test(event.key) || this.length >= 12) {
            event.preventDefault();
        }
    });
} catch (error) { }