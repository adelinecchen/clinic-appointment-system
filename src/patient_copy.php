<?php

declare(strict_types=1);

function patient_language(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $requested = (string) ($_GET['lang'] ?? '');
    if ($requested === 'en' || $requested === 'es') {
        $_SESSION['patient_lang'] = $requested;
    }

    return ($_SESSION['patient_lang'] ?? 'en') === 'es' ? 'es' : 'en';
}

function patient_text(string $key): string
{
    $copy = [
        'en' => [
            'book_title' => 'Book your visit',
            'book_lede' => 'Choose a time that works for you. Optional text reminders are available if you opt in below.',
            'perk_password' => 'No password needed',
            'perk_change' => 'Change or cancel any time',
            'perk_text' => 'Optional text reminders',
            'card_title' => 'Make an appointment',
            'step_visit' => 'What kind of visit?',
            'wellness' => 'First Visit',
            'wellness_note' => 'If this is your first time here',
            'follow' => 'Follow-up visit',
            'follow_note' => 'After your last visit',
            'step_time' => 'Choose a date and time',
            'choose_date' => 'Date',
            'choose_time' => 'Time',
            'cal_prev' => 'Previous',
            'cal_next' => 'Next',
            'cal_hint' => 'Mint days are open. Then pick a time.',
            'no_dates' => 'There are no open days right now. Please check again later.',
            'step_contact' => 'Your name and phone number',
            'full_name' => 'Full name',
            'phone' => 'Phone number',
            'sms_consent' => 'Text me about this visit (optional). Message and data rates may apply. Reply STOP to opt out; HELP for more info.',
            'person' => 'Name',
            'you' => 'You',
            'add_person' => 'Add another person',
            'remove_person' => 'Remove',
            'party_hint' => 'Each person gets the next 15 minutes.',
            'err_visit' => 'Choose a kind of visit.',
            'err_date' => 'Choose a date.',
            'err_time' => 'Choose an open time.',
            'err_name' => 'Enter your name.',
            'err_phone' => 'Enter a 10-digit phone number.',
            'err_party_name' => 'Enter a name for each person, or remove the blank line.',
            'err_save' => 'We could not save your visit. Please try again.',
            'book_button' => 'Book my visit',
            'save_title' => 'We save your time',
            'save_note' => 'You will see your visit right away.',
            'text_title' => 'Optional texts',
            'text_note' => 'If you opt in, we may text about this visit. Reply STOP anytime to opt out.',
            'confirm_title' => 'Reply YES to confirm',
            'confirm_note' => 'Reminder texts ask you to reply YES or NO — no app login needed.',
            'check' => 'Check status',
            'staff' => 'Staff login',
            'english' => 'English',
            'spanish' => 'Español',
            'full' => 'Full',
            'thanks' => 'Your visit is booked',
            'text_soon' => 'We texted',
            'text_soon_end' => 'Reply YES in that message to confirm, or NO to cancel. Message and data rates may apply.',
            'text_opted_pending' => 'You asked for texts about this visit. If a message does not arrive, check your phone number under Check status or call the clinic.',
            'text_no_sms' => 'No text was sent because you did not opt in. You can still change or cancel this visit anytime under Check status.',
            'with' => 'Also coming',
            'change' => 'Change this visit',
            'book_another' => 'Book another visit',
            'none' => 'Book a visit to see it here.',
            'status_title' => 'Check your visit',
            'status_lede' => 'Enter the phone number you used to book.',
            'find' => 'Find my visit',
            'missing' => 'We don’t see a visit for that number.',
            'book_instead' => 'Book a visit',
            'cancel' => 'Cancel visit',
            'canceled' => 'This visit is canceled.',
            'canceled_note' => 'You can book a new time whenever you are ready.',
            'reschedule' => 'Pick a new time',
            'save_change' => 'Save this time',
            'coming' => 'You are coming',
            'address' => '4440 Springfield Road, Glen Allen, Virginia',
            'address_note' => 'Suite 101. The sign outside says Surya P. Dhakar DDS.',
            'privacy_link' => 'Privacy Policy',
            'terms_link' => 'Terms',
            'footer_note' => 'Appointment booking for our clinic.',
            'privacy_title' => 'Privacy Policy',
            'privacy_lede' => 'How we handle information you give us when you book a visit or opt in to appointment texts.',
            'privacy_who_title' => 'Who we are',
            'privacy_who_body' => 'This booking site is operated by %s (Global Health and Education, Inc.).',
            'privacy_collect_title' => 'What we collect',
            'privacy_collect_body' => 'When you book or look up a visit, we collect your name, phone number, visit type, and appointment date and time. We use that information to schedule care and run the clinic desk.',
            'privacy_sms_title' => 'Appointment text messages',
            'privacy_sms_body' => 'Texts are optional. If you opt in (online checkbox or in-clinic consent process), we may text booking confirmations, reminders about two days before your visit, and cancel or reschedule notices. Message and data rates may apply. We do not use this program for marketing. Reply STOP to opt out; HELP for help. Providing a phone number alone is not consent to text.',
            'privacy_share_title' => 'Who we share with',
            'privacy_share_body' => 'We use service providers needed to run booking and (when live SMS is enabled) to deliver texts, such as our SMS provider. We do not sell your phone number. This page does not claim HIPAA compliance.',
            'privacy_rights_title' => 'Your choices',
            'privacy_rights_body' => 'You can skip the text opt-in, reply STOP anytime, or call the clinic to ask about your visit information.',
            'privacy_contact_title' => 'Contact',
            'privacy_contact_body' => 'Questions about this policy: call %s. Clinic address: %s.',
            'terms_title' => 'Terms & Conditions',
            'terms_lede' => 'Terms for using this appointment booking site and optional appointment text messages.',
            'terms_service_title' => 'Booking site',
            'terms_service_body' => '%s provides online and in-clinic appointment scheduling. Please enter accurate contact information so we can reach you about your visit.',
            'terms_sms_title' => 'SMS terms',
            'terms_sms_body' => 'By opting in to appointment texts, you agree to receive transactional messages from Global Health and Education, Inc. about your visits: booking confirmation, reminders (about two days before), and cancel or reschedule notices when those events happen. Message frequency varies with your appointments. Message and data rates may apply. Consent is not a condition of care.',
            'terms_optout_title' => 'Opt out and help',
            'terms_optout_body' => 'Reply STOP to cancel texts; START to opt in again after a STOP; HELP for help. You may also ask clinic staff for help with your visit.',
            'terms_conduct_title' => 'Site use',
            'terms_conduct_body' => 'Do not misuse the booking tools or attempt unauthorized access to staff areas. We may update these terms; the version on this page is the current one.',
            'terms_contact_title' => 'Contact',
            'terms_contact_body' => 'Questions: call %s. Clinic address: %s.',
            'legal_review_note' => 'Clinic and legal review may refine this page before live SMS registration is submitted.',
        ],
        'es' => [
            'book_title' => 'Reserve su visita',
            'book_lede' => 'Elija un horario. Los recordatorios por texto son opcionales si acepta abajo.',
            'perk_password' => 'No necesita contraseña',
            'perk_change' => 'Cambie o cancele cuando quiera',
            'perk_text' => 'Recordatorios por texto opcionales',
            'card_title' => 'Hacer una cita',
            'step_visit' => '¿Qué tipo de visita?',
            'wellness' => 'Primera visita',
            'wellness_note' => 'Si es la primera vez que viene',
            'follow' => 'Visita de seguimiento',
            'follow_note' => 'Después de su última visita',
            'step_time' => 'Elija una fecha y una hora',
            'choose_date' => 'Fecha',
            'choose_time' => 'Hora',
            'cal_prev' => 'Anterior',
            'cal_next' => 'Siguiente',
            'cal_hint' => 'Los días en verde están abiertos. Luego elija una hora.',
            'no_dates' => 'No hay días abiertos en este momento. Vuelva a revisar más tarde.',
            'step_contact' => 'Su nombre y teléfono',
            'full_name' => 'Nombre completo',
            'phone' => 'Teléfono',
            'sms_consent' => 'Envíeme textos sobre esta visita (opcional). Pueden aplicar tarifas. Responda STOP para cancelar; HELP para más información.',
            'person' => 'Nombre',
            'you' => 'Usted',
            'add_person' => 'Agregar otra persona',
            'remove_person' => 'Quitar',
            'party_hint' => 'Cada persona necesita los siguientes 15 minutos.',
            'err_visit' => 'Elija un tipo de visita.',
            'err_date' => 'Elija una fecha.',
            'err_time' => 'Elija un horario libre.',
            'err_name' => 'Escriba su nombre.',
            'err_phone' => 'Escriba un teléfono de 10 dígitos.',
            'err_party_name' => 'Escriba el nombre de cada persona, o quite la línea vacía.',
            'err_save' => 'No pudimos guardar su visita. Inténtelo de nuevo.',
            'book_button' => 'Reservar mi visita',
            'save_title' => 'Guardamos su horario',
            'save_note' => 'Verá su visita de inmediato.',
            'text_title' => 'Textos opcionales',
            'text_note' => 'Si acepta, podemos enviarle textos sobre esta visita. Responda STOP para cancelar.',
            'confirm_title' => 'Responda YES para confirmar',
            'confirm_note' => 'Los recordatorios piden YES o NO — no necesita iniciar sesión.',
            'check' => 'Ver mi cita',
            'staff' => 'Personal',
            'english' => 'English',
            'spanish' => 'Español',
            'full' => 'Lleno',
            'thanks' => 'Su visita está reservada',
            'text_soon' => 'Enviamos un mensaje a',
            'text_soon_end' => 'Responda YES para confirmar, o NO para cancelar. Pueden aplicar tarifas.',
            'text_opted_pending' => 'Pidió textos sobre esta visita. Si no llega un mensaje, revise su teléfono en Ver mi cita o llame a la clínica.',
            'text_no_sms' => 'No se envió un texto porque no optó por recibirlos. Aún puede cambiar o cancelar esta visita en Ver mi cita.',
            'with' => 'También viene',
            'change' => 'Cambiar esta visita',
            'book_another' => 'Reservar otra visita',
            'none' => 'Reserve una visita para verla aquí.',
            'status_title' => 'Ver su visita',
            'status_lede' => 'Escriba el teléfono que usó para reservar.',
            'find' => 'Buscar mi visita',
            'missing' => 'No encontramos una visita con ese número.',
            'book_instead' => 'Reservar una visita',
            'cancel' => 'Cancelar visita',
            'canceled' => 'Esta visita está cancelada.',
            'canceled_note' => 'Puede reservar otro horario cuando quiera.',
            'reschedule' => 'Elegir otro horario',
            'save_change' => 'Guardar este horario',
            'coming' => 'Usted viene',
            'address' => '4440 Springfield Road, Glen Allen, Virginia',
            'address_note' => 'Suite 101. El letrero de afuera dice Surya P. Dhakar DDS.',
            'privacy_link' => 'Privacidad',
            'terms_link' => 'Términos',
            'footer_note' => 'Reservas de citas de nuestra clínica.',
            'privacy_title' => 'Política de privacidad',
            'privacy_lede' => 'Cómo manejamos la información que nos da al reservar una visita o aceptar textos sobre la cita.',
            'privacy_who_title' => 'Quiénes somos',
            'privacy_who_body' => 'Este sitio de reservas lo opera %s (Global Health and Education, Inc.).',
            'privacy_collect_title' => 'Qué recopilamos',
            'privacy_collect_body' => 'Al reservar o consultar una visita, recopilamos nombre, teléfono, tipo de visita y fecha y hora. Usamos esa información para programar la atención y el mostrador de la clínica.',
            'privacy_sms_title' => 'Mensajes de texto sobre la cita',
            'privacy_sms_body' => 'Los textos son opcionales. Si acepta (casilla en línea o proceso de consentimiento en la clínica), podemos enviar confirmación de reserva, recordatorios unos dos días antes, y avisos de cancelación o cambio de horario. Pueden aplicar tarifas. No usamos este programa para marketing. Responda STOP para cancelar; HELP para ayuda. Dar el teléfono solo no es consentimiento para textos.',
            'privacy_share_title' => 'Con quién compartimos',
            'privacy_share_body' => 'Usamos proveedores necesarios para reservas y (cuando el SMS esté activo) para entregar textos, como nuestro proveedor de SMS. No vendemos su número. Esta página no afirma cumplimiento HIPAA.',
            'privacy_rights_title' => 'Sus opciones',
            'privacy_rights_body' => 'Puede no aceptar textos, responder STOP en cualquier momento, o llamar a la clínica sobre su visita.',
            'privacy_contact_title' => 'Contacto',
            'privacy_contact_body' => 'Preguntas sobre esta política: llame al %s. Dirección: %s.',
            'terms_title' => 'Términos y condiciones',
            'terms_lede' => 'Términos para usar este sitio de reservas y los textos opcionales sobre la cita.',
            'terms_service_title' => 'Sitio de reservas',
            'terms_service_body' => '%s ofrece programación de citas en línea y en la clínica. Ingrese datos de contacto correctos para que podamos comunicarnos sobre su visita.',
            'terms_sms_title' => 'Términos de SMS',
            'terms_sms_body' => 'Al aceptar textos sobre la cita, acepta mensajes transaccionales de Global Health and Education, Inc. sobre sus visitas: confirmación de reserva, recordatorios (unos dos días antes), y avisos de cancelación o cambio cuando ocurran. La frecuencia depende de sus citas. Pueden aplicar tarifas. El consentimiento no es condición para recibir atención.',
            'terms_optout_title' => 'Cancelar y ayuda',
            'terms_optout_body' => 'Responda STOP para cancelar textos; START para volver a aceptar después de STOP; HELP para ayuda. También puede pedir ayuda al personal.',
            'terms_conduct_title' => 'Uso del sitio',
            'terms_conduct_body' => 'No use indebidamente las herramientas de reserva ni intente acceso no autorizado al área del personal. Podemos actualizar estos términos; la versión en esta página es la vigente.',
            'terms_contact_title' => 'Contacto',
            'terms_contact_body' => 'Preguntas: llame al %s. Dirección: %s.',
            'legal_review_note' => 'La clínica y su asesoría legal pueden ajustar esta página antes de enviar el registro de SMS.',
        ],
    ];

    $lang = patient_language();

    return $copy[$lang][$key] ?? $copy['en'][$key] ?? $key;
}

function patient_fit_message(int $count): string
{
    if (patient_language() === 'es') {
        return $count === 1
            ? 'Este horario es para 1 persona. Reserve a los demás en otra visita.'
            : 'Este horario es para ' . $count . ' personas. Reserve a los demás en otra visita.';
    }

    return $count === 1
        ? 'This time fits 1 person. Book anyone else as another visit.'
        : 'This time fits ' . $count . ' people. Book anyone else as another visit.';
}

function patient_error_text(string $key, string $code): string
{
    if ($key === 'party') {
        return patient_fit_message((int) $code);
    }

    return patient_text('err_' . $code);
}
