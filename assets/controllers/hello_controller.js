import { Controller } from '@hotwired/stimulus';

/* Contrôleur Stimulus d'exemple associé à data-controller="hello". */
export default class extends Controller {
    connect() {
        this.element.textContent = 'Hello Stimulus! Edit me in assets/controllers/hello_controller.js';
    }
}
