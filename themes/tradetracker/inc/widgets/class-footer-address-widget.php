<?php
/*
 * Footer_Address_Widget
 *
 * **/

class Footer_Address_Widget extends WP_Widget {

    /** constructor */
    function __construct() {
        parent::__construct(
            'featured-deal-widget',
            __( 'TT Address Widget', 'daily-deal' ),
            array( 'classname' => 'tt-address-widget', 'description' => __( 'Display Office Addresses', 'daily-deal' ) )
        );
    }

    /**
     * This is the Widget
     **/
    function widget( $args, $instance ) {
        global $regions_icon;
        extract( $args );
        $currentLanguage = get_bloginfo( 'language' );

        switch ( $currentLanguage ) {
            case "es-AR":
                $contactAddress     = "/ar";
                $form               = '[contact-form-7 id="1120290" title="form ar"]';
                $messageText        = '¡Tu mensaje ha sido enviado!';
                $messageDescription = 'Gracias por tu mensaje. Nos comunicaremos con usted dentro de un día hábil a través de los datos de contacto que proporcionó.';
                $secondModalButton  = 'volver a la página';
                break;
            case "nl-BE":
                $form               = '[contact-form-7 id="1120291" title="form benl"]';
                $contactAddress     = "/benl";
                $messageText        = 'Bericht verstuurd!';
                $messageDescription = 'Bedankt voor je bericht. We nemen uiterlijk de volgende werkdag contact met je op.';
                $secondModalButton  = 'Terug';
                break;
            case "fr-BE":
                $form               = '[contact-form-7 id="1120292" title="form befr"]';
                $contactAddress     = "/befr";
                $messageText        = 'Votre message a été envoyé!';
                $messageDescription = 'Merci pour votre message. Nous vous répondrons dans un délai d&#8217;un jour ouvrable via les coordonnées que vous avez fournies';
                $secondModalButton  = 'Retour à la page';
                break;
            case "en-CA":
                $contactAddress     = '/caen';
                $form               = '[contact-form-7 id="1117568" title="CF Contact Page CAEN"]';
                $messageText        = 'Your message has been sent!';
                $messageDescription = 'Thank you for your message. We&#8217;ll get back to you within one business day via the contact details you provided.';
                $secondModalButton  = 'Back to page';
                break;
            case "fr-CA":
                $contactAddress     = "/cafr";
                $form               = '[contact-form-7 id="1120293" title="form cafr"]';
                $messageText        = 'Votre message a été envoyé!';
                $messageDescription = 'Merci pour votre message. Nous vous répondrons dans un délai d&#8217;un jour ouvrable via les coordonnées que vous avez fournies';
                $secondModalButton  = 'Retour à la page';
                break;
            case "cs-CZ":
                $contactAddress     = "/cz";
                $form               = '[contact-form-7 id="1120294" title="form cz"]';
                $messageText        = 'Vaše zpráva byla odeslána!';
                $messageDescription = 'Děkuji vám za vaši zprávu. Ozveme se vám zpět do jednoho pracovního dne prostřednictvím vámi poskytnutých kontaktních údajů.';
                $secondModalButton  = 'Zpět na stránku';
                break;
            case "da-DK":
                $contactAddress     = "/dk";
                $form               = '[contact-form-7 id="1120295" title="form da"]';
                $messageText        = 'Din besked er blevet sendt!';
                $messageDescription = 'Tak for din besked. Vi vender tilbage til dig inden for en hverdag via de kontaktoplysninger, du har angivet.';
                $secondModalButton  = 'Tilbage til siden';
                break;
            case "nl-NL":
                $contactAddress     = "/nl";
                $form               = '[contact-form-7 id="1120296" title="form nl"]';
                $messageText        = 'Bericht verstuurd!';
                $messageDescription = 'Bedankt voor je bericht. We nemen uiterlijk de volgende werkdag contact met je op.';
                $secondModalButton  = 'Terug';
                break;
            case "en-EE":
                $contactAddress     = "/ee";
                $form               = '[contact-form-7 id="1120297" title="form ee"]';
                $messageText        = 'Your message has been sent!';
                $messageDescription = 'Thank you for your message. We&#8217;ll get back to you within one business day via the contact details you provided.';
                $secondModalButton  = 'Back to page';
                break;
            case "fi-FI":
                $contactAddress     = "/fi";
                $form               = '[contact-form-7 id="1120298" title="form fi"]';
                $messageText        = 'Viestisi on lähetetty!';
                $messageDescription = 'Kiitos viestistäsi. Otamme sinuun yhteyttä yhden arkipäivän kuluessa antamiesi yhteystietojen kautta.';
                $secondModalButton  = 'Takaisin sivulle';
                break;
            case "fr-FR":
                $contactAddress     = "/fr";
                $form               = '[contact-form-7 id="1120299" title="form fr"]';
                $messageText        = 'Votre message a été envoyé!';
                $messageDescription = 'Merci pour votre message. Nous vous répondrons dans un délai d&#8217;un jour ouvrable via les coordonnées que vous avez fournies';
                $secondModalButton  = 'Retour à la page';
                break;
            case "de-DE":
                $contactAddress     = "/de";
                $form               = '[contact-form-7 id="1120300" title="form de"]';
                $messageText        = 'Bericht verstuurd!';
                $messageDescription = 'Bedankt voor je bericht. We nemen uiterlijk de volgende werkdag contact met je op.';
                $secondModalButton  = 'Terug';
                break;
            case "hu-HU":
                $contactAddress     = "/hu";
                $form               = '[contact-form-7 id="1120301" title="form hu"]';
                $messageText        = 'Az üzenet el lett küldve!';
                $messageDescription = 'Köszönöm az üzenetet. Egy munkanapon belül felvesszük Önnel a kapcsolatot az Ön által megadott elérhetőségeken.';
                $secondModalButton  = 'Vissza az oldalra';
                break;
            case "en-IN":
                $contactAddress     = "/in";
                $form               = '[contact-form-7 id="1120302" title="form in"]';
                $messageText        = 'Your message has been sent!';
                $messageDescription = 'Thank you for your message. We&#8217;ll get back to you within one business day via the contact details you provided.';
                $secondModalButton  = 'Back to page';
                break;
            case "it-IT":
                $contactAddress     = "/it";
                $form               = '[contact-form-7 id="1120303" title="form it"]';
                $messageText        = 'Il tuo messaggio è stato inviato!';
                $messageDescription = 'Grazie per il vostro messaggio. Ti risponderemo entro un giorno lavorativo tramite i dettagli di contatto che hai fornito.';
                $secondModalButton  = 'Torna alla pagina';
                break;
            case "es-MX":
                $contactAddress     = "/mx";
                $form               = '[contact-form-7 id="1120304" title="form mx"]';
                $messageText        = '¡Tu mensaje ha sido enviado!';
                $messageDescription = 'Gracias por tu mensaje. Nos comunicaremos con usted dentro de un día hábil a través de los datos de contacto que proporcionó.';
                $secondModalButton  = 'volver a la página';
                break;
            case "nb-NO":
                $contactAddress     = "/no";
                $form               = '[contact-form-7 id="1120305" title="form no"]';
                $messageText        = 'Din melding har blitt sendt!';
                $messageDescription = 'Takk for meldingen. Vi kommer tilbake til deg innen én virkedag via kontaktinformasjonen du oppga.';
                $secondModalButton  = 'Tilbake til siden';
                break;
            case "de-AT":
                $contactAddress     = "/at";
                $form               = '[contact-form-7 id="1120306" title="form at"]';
                $messageText        = 'Bericht verstuurd!';
                $messageDescription = 'Bedankt voor je bericht. We nemen uiterlijk de volgende werkdag contact met je op.';
                $secondModalButton  = 'Terug';
                break;
            case "pl-PL":
                $contactAddress     = "/pl";
                $form               = '[contact-form-7 id="1120307" title="form pl"]';
                $messageText        = 'Twoja wiadomość została wysłana!';
                $messageDescription = 'Dziękuję za Twoją wiadomość. Skontaktujemy się z Tobą w ciągu jednego dnia roboczego, korzystając z podanych przez Ciebie danych kontaktowych.';
                $secondModalButton  = 'Powrót do strony';
                break;
            case "pt-BR":
                $contactAddress     = "/br";
                $form               = '[contact-form-7 id="1120308" title="form br"]';
                $messageText        = 'Sua mensagem foi enviada!';
                $messageDescription = 'Obrigado pela sua mensagem. Entraremos em contato com você dentro de um dia útil através dos detalhes de contato que você forneceu.';
                $secondModalButton  = 'Voltar à página';
                break;
            case "pt-PT":
                $contactAddress     = "/pt";
                $form               = '[contact-form-7 id="1120309" title="form pt"]';
                $messageText        = 'Sua mensagem foi enviada!';
                $messageDescription = 'Obrigado pela sua mensagem. Entraremos em contato com você dentro de um dia útil através dos detalhes de contato que você forneceu.';
                $secondModalButton  = 'Voltar à página';
                break;
            case "ru-RU":
                $contactAddress     = "/ru";
                $form               = '[contact-form-7 id="1120310" title="form ru"]';
                $messageText        = 'Ваше сообщение было отправлено!';
                $messageDescription = 'Спасибо за ваше сообщение. Мы свяжемся с вами в течение одного рабочего дня по указанным вами контактным данным.';
                $secondModalButton  = 'Назад на страницу';
                break;
            case "de-CH":
                $contactAddress     = "/ch";
                $form               = '[contact-form-7 id="1120312" title="form ch"]';
                $messageText        = 'Bericht verstuurd!';
                $messageDescription = 'Bedankt voor je bericht. We nemen uiterlijk de volgende werkdag contact met je op.';
                $secondModalButton  = 'Terug';
                break;
            case "es-ES":
                $contactAddress     = "/es";
                $form               = '[contact-form-7 id="1120311" title="form ch"]';
                $messageText        = '¡Tu mensaje ha sido enviado!';
                $messageDescription = 'Gracias por tu mensaje. Nos comunicaremos con usted dentro de un día hábil a través de los datos de contacto que proporcionó.';
                $secondModalButton  = 'volver a la página';
                break;
            case "sv-SE":
                $contactAddress     = "/se";
                $form               = '[contact-form-7 id="1120313" title="form es"]';
                $messageText        = 'Ditt meddelande har skickats!';
                $messageDescription = 'Tack för ditt meddelande. Vi återkommer till dig inom en arbetsdag via kontaktuppgifterna du angett.';
                $secondModalButton  = 'Tillbaka till sidan';
                break;
            case "uk-UA":
                $contactAddress     = "/ua";
                $form               = '[contact-form-7 id="1120317" title="form ua"]';
                $messageText        = 'Ваше повідомлення було відправлене!';
                $messageDescription = 'Дякую за повідомлення. Ми зв’яжемося з вами протягом одного робочого дня за вказаними вами контактними даними.';
                $secondModalButton  = 'Повернутися на сторінку';
                break;
            case "en-AE":
                $contactAddress     = "/ae";
                $form               = '[contact-form-7 id="1120315" title="form gb"]';
                $messageText        = 'Your message has been sent!';
                $messageDescription = 'Thank you for your message. We&#8217;ll get back to you within one business day via the contact details you provided.';
                $secondModalButton  = 'Back to page';
                break;
            case "en-GB":
                $contactAddress     = "/gb";
                $form               = '[contact-form-7 id="1120315" title="form gb"]';
                $messageText        = 'Your message has been sent!';
                $messageDescription = 'Thank you for your message. We&#8217;ll get back to you within one business day via the contact details you provided.';
                $secondModalButton  = 'Back to page';
                break;
            case "en-US":
                $contactAddress     = "/us";
                $form               = '[contact-form-7 id="1120314" title="form us"]';
                $messageText        = 'Your message has been sent!';
                $messageDescription = 'Thank you for your message. We&#8217;ll get back to you within one business day via the contact details you provided.';
                $secondModalButton  = 'Back to page';
                break;
            default:
        }

        // Widget options
        if ( array_key_exists( 'title', $instance ) ) {
            $title = apply_filters( 'widget_title', $instance['title'] ); // Title
        } else {
            $title = 'Contact Us';

        }

        // echo $before_widget;
        $page         = get_page_by_title( $instance['post_type'], ARRAY_A, 'office-location' );
        $page_id      = $page['ID'];
        $phone_number = get_post_meta( $page_id, 'wpcf-office-phone-number', true );
        ?>

        <div class="vc_col-sm-3">
            <div class="footer-office-location">
                <div class="regions-icon-container"><?php echo $regions_icon; ?></div>
                <div><h3><?php echo get_post_meta( $page_id, 'wpcf-office-country', true ); ?></h3></div>
            </div>

            <p class="footer-office-address"><?php echo $page['post_content']; ?></p>

            <br/>

            <?php
            if ( ! empty( get_post_meta( $page_id, 'wpcf-additional-content', true ) ) ) {
                echo '<p class="footer-office-address">' . strip_tags( get_post_meta( $page_id, 'wpcf-additional-content', true ), '<a><br/>' ) . '</p>';
                echo '<br/>';
            }
            $default_contact = home_url( '/contact-us/' );
            $wpml_permalink  = apply_filters( 'wpml_permalink', $default_contact, ICL_LANGUAGE_CODE, true );
            ?>
        </div>

        <div class="vc_col-sm-3" data-debug="<?php echo $page_id; ?>">
            <p class="footer-h3"><?php echo $title; ?></p>
            <a class="footer-email" href="<?php echo $wpml_permalink; ?>"><?php echo _e( 'Contact Us', 'tradetracker' ); ?></a>
            <br/>
            <a class="phone-number" href="tel:<?php echo str_replace( " ", "", $phone_number ); ?>"><?php echo $phone_number; ?></a>
            <span class="small-text">&nbsp;</span>
        </div>

        <?php

        // echo $after_widget;
    }

    /** Widget control update */
    function update( $new_instance, $old_instance ) {
        $instance = $old_instance;
        $instance['title']     = strip_tags( $new_instance['title'] );
        $instance['post_type'] = strip_tags( $new_instance['post_type'] );
        return $instance;
    }

    /**
     * Widget settings
     **/
    function form( $instance ) {
        // instance exist? if not set defaults
        if ( $instance ) {
            $title = strip_tags( $instance['title'] );
        }

        $args = array(
            'posts_per_page'   => - 1,
            'post_type'        => 'office-location',
            'post_status'      => 'publish',
            'suppress_filters' => false
        );
        $posts_array = get_posts( $args ); ?>
        <p>
            <label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php echo __( 'Title:' ); ?></label>
            <input id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo $title; ?>" class="widefat"/>
        </p>

        <p>
            <label for="<?php echo $this->get_field_id( 'post_type' ); ?>"><?php echo __( 'Select Country:' ); ?></label>
            <select name="<?php echo $this->get_field_name( 'post_type' ); ?>" id="<?php echo $this->get_field_id( 'post_type' ); ?>" class="post-type-selector">
                <option value=""> Please choose the country to pull the address.</option>
                <?php
                foreach ( $posts_array as $key => $post_type ) {
                    echo '<option value="' . $post_type->post_title . '" ' . selected( $post_type->post_title, isset( $instance['post_type'] ) ? $instance['post_type'] : '', false ) . '>' . $post_type->post_title . '</option>';
                }
                ?>
            </select>
        </p>
        <?php
    }
}