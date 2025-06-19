<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'Pole :attribute musi zostać zaakceptowane.',
    'accepted_if' => 'Pole :attribute musi zostać zaakceptowane gdy :other ma wartość :value.',
    'active_url' => 'Pole :attribute jest nieprawidłowym adresem URL.',
    'after' => 'Pole :attribute musi być datą późniejszą od :date.',
    'after_or_equal' => 'Pole :attribute musi być datą nie wcześniejszą niż :date.',
    'alpha' => 'Pole :attribute może zawierać jedynie litery.',
    'alpha_dash' => 'Pole :attribute może zawierać jedynie litery, cyfry i myślniki.',
    'alpha_num' => 'Pole :attribute może zawierać jedynie litery i cyfry.',
    'array' => 'Pole :attribute musi być tablicą.',
    'before' => 'Pole :attribute musi być datą wcześniejszą od :date.',
    'before_or_equal' => 'Pole :attribute musi być datą nie późniejszą niż :date.',
    'between' => [
        'array' => 'Pole :attribute musi składać się z :min - :max elementów.',
        'file' => 'Pole :attribute musi zawierać się w granicach :min - :max kilobajtów.',
        'numeric' => 'Pole :attribute musi zawierać się w granicach :min - :max.',
        'string' => 'Pole :attribute musi zawierać się w granicach :min - :max znaków.',
    ],
    'boolean' => 'Pole :attribute musi mieć wartość logiczną prawda/fałsz.',
    'confirmed' => 'Potwierdzenie pola :attribute nie zgadza się.',
    'current_password' => 'Hasło jest nieprawidłowe.',
    'date' => 'Pole :attribute nie jest prawidłową datą.',
    'date_equals' => 'Pole :attribute musi być datą równą :date.',
    'date_format' => 'Pole :attribute nie jest w formacie :format.',
    'declined' => 'Pole :attribute musi zostać odrzucone.',
    'declined_if' => 'Pole :attribute musi zostać odrzucone gdy :other ma wartość :value.',
    'different' => 'Pole :attribute oraz :other muszą się różnić.',
    'digits' => 'Pole :attribute musi składać się z :digits cyfr.',
    'digits_between' => 'Pole :attribute musi mieć od :min do :max cyfr.',
    'dimensions' => 'Pole :attribute ma niepoprawne wymiary.',
    'distinct' => 'Pole :attribute ma zduplikowane wartości.',
    'doesnt_end_with' => 'Pole :attribute nie może kończyć się jednym z następujących: :values.',
    'doesnt_start_with' => 'Pole :attribute nie może zaczynać się od jednego z następujących: :values.',
    'email' => 'Pole :attribute nie jest poprawnym adresem e-mail.',
    'ends_with' => 'Pole :attribute musi kończyć się jedną z następujących wartości: :values.',
    'enum' => 'Wybrana wartość dla :attribute jest nieprawidłowa.',
    'exists' => 'Zaznaczone pole :attribute jest nieprawidłowe.',
    'file' => 'Pole :attribute musi być plikiem.',
    'filled' => 'Pole :attribute nie może być puste.',
    'gt' => [
        'array' => 'Pole :attribute musi mieć więcej niż :value elementów.',
        'file' => 'Pole :attribute musi być większe niż :value kilobajtów.',
        'numeric' => 'Pole :attribute musi być większe niż :value.',
        'string' => 'Pole :attribute musi być dłuższe niż :value znaków.',
    ],
    'gte' => [
        'array' => 'Pole :attribute musi mieć :value lub więcej elementów.',
        'file' => 'Pole :attribute musi być większe lub równe :value kilobajtów.',
        'numeric' => 'Pole :attribute musi być większe lub równe :value.',
        'string' => 'Pole :attribute musi być dłuższe lub równe :value znaków.',
    ],
    'image' => 'Pole :attribute musi być obrazkiem.',
    'in' => 'Zaznaczony element :attribute jest nieprawidłowy.',
    'in_array' => 'Pole :attribute nie znajduje się w :other.',
    'integer' => 'Pole :attribute musi być liczbą całkowitą.',
    'ip' => 'Pole :attribute musi być prawidłowym adresem IP.',
    'ipv4' => 'Pole :attribute musi być prawidłowym adresem IPv4.',
    'ipv6' => 'Pole :attribute musi być prawidłowym adresem IPv6.',
    'json' => 'Pole :attribute musi być poprawnym ciągiem znaków JSON.',
    'lt' => [
        'array' => 'Pole :attribute musi mieć mniej niż :value elementów.',
        'file' => 'Pole :attribute musi być mniejsze niż :value kilobajtów.',
        'numeric' => 'Pole :attribute musi być mniejsze niż :value.',
        'string' => 'Pole :attribute musi być krótsze niż :value znaków.',
    ],
    'lte' => [
        'array' => 'Pole :attribute musi mieć :value lub mniej elementów.',
        'file' => 'Pole :attribute musi być mniejsze lub równe :value kilobajtów.',
        'numeric' => 'Pole :attribute musi być mniejsze lub równe :value.',
        'string' => 'Pole :attribute musi być krótsze lub równe :value znaków.',
    ],
    'mac_address' => 'Pole :attribute musi być prawidłowym adresem MAC.',
    'max' => [
        'array' => 'Pole :attribute nie może mieć więcej niż :max elementów.',
        'file' => 'Pole :attribute nie może być większe niż :max kilobajtów.',
        'numeric' => 'Pole :attribute nie może być większe niż :max.',
        'string' => 'Pole :attribute nie może być dłuższe niż :max znaków.',
    ],
    'max_digits' => 'Pole :attribute nie może mieć więcej niż :max cyfr.',
    'mimes' => 'Pole :attribute musi być plikiem typu :values.',
    'mimetypes' => 'Pole :attribute musi być plikiem typu :values.',
    'min' => [
        'array' => 'Pole :attribute musi mieć przynajmniej :min elementów.',
        'file' => 'Pole :attribute musi mieć przynajmniej :min kilobajtów.',
        'numeric' => 'Pole :attribute musi być nie mniejsze od :min.',
        'string' => 'Pole :attribute musi mieć przynajmniej :min znaków.',
    ],
    'min_digits' => 'Pole :attribute musi mieć co najmniej :min cyfr.',
    'multiple_of' => 'Pole :attribute musi być wielokrotnością :value',
    'not_in' => 'Zaznaczony :attribute jest nieprawidłowy.',
    'not_regex' => 'Format pola :attribute jest nieprawidłowy.',
    'numeric' => 'Pole :attribute musi być liczbą.',
    'password' => [
        'letters' => 'Pole :attribute musi zawierać co najmniej jedną literę.',
        'mixed' => 'Pole :attribute musi zawierać co najmniej jedną wielką i jedną małą literę.',
        'numbers' => 'Pole :attribute musi zawierać co najmniej jedną cyfrę.',
        'symbols' => 'Pole :attribute musi zawierać co najmniej jeden symbol.',
        'uncompromised' => 'Podany :attribute pojawił się w wycieku danych. Wybierz inny :attribute.',
    ],
    'present' => 'Pole :attribute musi być obecne.',
    'prohibited' => 'Pole :attribute jest zabronione.',
    'prohibited_if' => 'Pole :attribute jest zabronione, gdy :other jest :value.',
    'prohibited_unless' => 'Pole :attribute jest zabronione, chyba że :other jest w :values.',
    'prohibits' => 'Pole :attribute zabrania obecności :other.',
    'regex' => 'Format pola :attribute jest nieprawidłowy.',
    'required' => 'Pole :attribute jest wymagane.',
    'required_array_keys' => 'Pole :attribute musi zawierać wpisy dla: :values.',
    'required_if' => 'Pole :attribute jest wymagane gdy :other jest :value.',
    'required_if_accepted' => 'Pole :attribute jest wymagane gdy :other jest zaakceptowane.',
    'required_unless' => 'Pole :attribute jest wymagane jeżeli :other nie znajduje się w :values.',
    'required_with' => 'Pole :attribute jest wymagane gdy :values jest obecny.',
    'required_with_all' => 'Pole :attribute jest wymagane gdy :values są obecne.',
    'required_without' => 'Pole :attribute jest wymagane gdy :values nie jest obecny.',
    'required_without_all' => 'Pole :attribute jest wymagane gdy żadne z :values nie są obecne.',
    'same' => 'Pole :attribute i :other muszą być zgodne.',
    'size' => [
        'array' => 'Pole :attribute musi zawierać :size elementów.',
        'file' => 'Pole :attribute musi mieć :size kilobajtów.',
        'numeric' => 'Pole :attribute musi mieć :size.',
        'string' => 'Pole :attribute musi mieć :size znaków.',
    ],
    'starts_with' => 'Pole :attribute musi zaczynać się jedną z następujących wartości: :values.',
    'string' => 'Pole :attribute musi być ciągiem znaków.',
    'timezone' => 'Pole :attribute musi być prawidłową strefą czasową.',
    'unique' => 'Pole :attribute musi być unikalne.',
    'uploaded' => 'Nie udało się wgrać pliku :attribute.',
    'url' => 'Format pola :attribute jest nieprawidłowy.',
    'uuid' => 'Pole :attribute musi być poprawnym identyfikatorem UUID.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'firstname' => [
            'required' => 'Pole imię jest wymagane.',
            'not_regex' => 'Imię nie może zawierać cyfr.',
        ],
        'lastname' => [
            'required' => 'Pole nazwisko jest wymagane.',
            'not_regex' => 'Nazwisko nie może zawierać cyfr.',
        ],
        'email' => [
            'required' => 'Pole email jest wymagane.',
            'email' => 'Podany adres email jest nieprawidłowy.',
            'unique' => 'Podany adres email jest już zajęty.',
        ],
        'password' => [
            'required' => 'Pole hasło jest wymagane.',
            'min' => 'Hasło musi mieć co najmniej 8 znaków.',
            'confirmed' => 'Potwierdzenie hasła nie zgadza się.',
        ],
        'phone' => [
            'regex' => 'Podaj poprawny polski numer telefonu (9 cyfr).',
        ],
        'role' => [
            'required' => 'Rola użytkownika jest wymagana.',
            'in' => 'Wybrana rola jest nieprawidłowa.',
        ],
        'edit_firstname' => [
            'required' => 'Pole imię jest wymagane.',
            'not_regex' => 'Imię nie może zawierać cyfr.',
        ],
        'edit_lastname' => [
            'required' => 'Pole nazwisko jest wymagane.',
            'not_regex' => 'Nazwisko nie może zawierać cyfr.',
        ],
        'edit_email' => [
            'required' => 'Pole email jest wymagane.',
            'email' => 'Podany adres email jest nieprawidłowy.',
            'unique' => 'Podany adres email jest już zajęty.',
        ],
        'edit_phone' => [
            'regex' => 'Podaj poprawny polski numer telefonu (9 cyfr).',
        ],
        'edit_password' => [
            'min' => 'Hasło musi mieć co najmniej 8 znaków.',
            'confirmed' => 'Potwierdzenie hasła nie zgadza się.',
        ],
        'edit_role' => [
            'required' => 'Rola użytkownika jest wymagana.',
            'in' => 'Wybrana rola jest nieprawidłowa.',
        ],
        'edit_name' => [
            'required' => 'Nazwa jest wymagana.',
            'string' => 'Nazwa musi być tekstem.',
            'max' => 'Nazwa nie może być dłuższa niż :max znaków.',
        ],
        'edit_species' => [
            'required' => 'Gatunek jest wymagany.',
            'string' => 'Gatunek musi być tekstem.',
            'max' => 'Gatunek nie może być dłuższy niż :max znaków.',
        ],
        'edit_description' => [
            'required' => 'Opis jest wymagany.',
            'string' => 'Opis musi być tekstem.',
        ],
        'edit_image' => [
            'image' => 'Plik musi być obrazem.',
            'max' => 'Obraz nie może być większy niż :max kilobajtów.',
            'mimes' => 'Obraz musi być w jednym z formatów: :values.',
        ],
        'price' => [
            'required' => 'Cena jest wymagana.',
            'numeric' => 'Cena musi być liczbą.',
            'min' => 'Cena musi być większa lub równa :min.',
            'max' => 'Cena musi być mniejsza lub równa :max.',
        ],
        'ticket_type_id' => [
            'required' => 'Wybór typu biletu jest wymagany.',
            'exists' => 'Wybrany typ biletu nie istnieje.',
        ],
        'quantity' => [
            'required' => 'Ilość biletów jest wymagana.',
            'integer' => 'Ilość biletów musi być liczbą całkowitą.',
            'min' => 'Ilość biletów musi wynosić co najmniej :min.',
            'max' => 'Ilość biletów nie może przekraczać :max.',
        ],
        'price' => [
            'required' => 'Cena biletu jest wymagana.',
            'numeric' => 'Cena biletu musi być liczbą.',
            'min' => 'Cena biletu musi być większa lub równa :min.',
        ],
        'valid_from' => [
            'required' => 'Data ważności biletu od jest wymagana.',
            'date' => 'Podana wartość nie jest prawidłową datą.',
            'after_or_equal' => 'Data ważności od musi być dzisiejsza lub późniejsza.',
        ],
        'valid_until' => [
            'required' => 'Data ważności biletu do jest wymagana.',
            'date' => 'Podana wartość nie jest prawidłową datą.',
            'after' => 'Data ważności do musi być późniejsza niż data ważności od.',
        ],

        'edit_ticket_type_id' => [
            'required' => 'Wybór typu biletu jest wymagany.',
            'exists' => 'Wybrany typ biletu nie istnieje.',
        ],
        'edit_quantity' => [
            'required' => 'Ilość biletów jest wymagana.',
            'integer' => 'Ilość biletów musi być liczbą całkowitą.',
            'min' => 'Ilość biletów musi wynosić co najmniej :min.',
            'max' => 'Ilość biletów nie może przekraczać :max.',
        ],
        'edit_price' => [
            'required' => 'Cena biletu jest wymagana.',
            'numeric' => 'Cena biletu musi być liczbą.',
            'min' => 'Cena biletu musi być większa lub równa :min.',
        ],
        'edit_valid_from' => [
            'required' => 'Data ważności biletu od jest wymagana.',
            'date' => 'Podana wartość nie jest prawidłową datą.',
        ],
        'edit_valid_until' => [
            'required' => 'Data ważności biletu do jest wymagana.',
            'date' => 'Podana wartość nie jest prawidłową datą.',
            'after' => 'Data ważności do musi być późniejsza niż data ważności od.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'firstname' => 'imię',
        'lastname' => 'nazwisko',
        'email' => 'adres e-mail',
        'password' => 'hasło',
        'password_confirmation' => 'potwierdzenie hasła',
        'phone' => 'numer telefonu',
        'role' => 'rola',

        'edit_firstname' => 'imię',
        'edit_lastname' => 'nazwisko',
        'edit_email' => 'adres e-mail',
        'edit_password' => 'hasło',
        'edit_password_confirmation' => 'potwierdzenie hasła',
        'edit_phone' => 'numer telefonu',
        'edit_role' => 'rola',

        'name' => 'nazwa',
        'species' => 'gatunek',
        'description' => 'opis',
        'image' => 'zdjęcie',

        'edit_name' => 'nazwa',
        'edit_species' => 'gatunek',
        'edit_description' => 'opis',
        'edit_image' => 'zdjęcie',

        'ticket_type_id' => 'typ biletu',
        'quantity' => 'ilość',
        'price' => 'cena',
        'valid_from' => 'data ważności od',
        'valid_until' => 'data ważności do',
        'qr_code' => 'kod QR',
        'used' => 'wykorzystany',

        'edit_ticket_type_id' => 'typ biletu',
        'edit_quantity' => 'ilość',
        'edit_price' => 'cena',
        'edit_valid_from' => 'data ważności od',
        'edit_valid_until' => 'data ważności do',
        'edit_used' => 'wykorzystany',

        'visit_date' => 'data wizyty',
        'visit_time' => 'godzina wizyty',
        'group_size' => 'liczba osób w grupie',
        'guide_requested' => 'przewodnik',
        'joined_group_reservation_id' => 'dołączenie do grupy',

        'order_number' => 'numer zamówienia',
        'total_amount' => 'łączna kwota',
        'payment_status' => 'status płatności',
        'payment_method' => 'metoda płatności',
        'stripe_session_id' => 'ID sesji Stripe',
        'status' => 'status',
    ],
];
