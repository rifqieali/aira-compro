import Alpine from 'alpinejs';
import submissionForm from './submission-form';

window.Alpine = Alpine;
Alpine.data('submissionForm', submissionForm);
Alpine.start();
