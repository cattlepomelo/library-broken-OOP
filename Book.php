<?php

class Book {
    public $title;
    public $author;
    public $status;

    public function __construct($title, $author, $status = 'available') {
        $this->title = $title;
        $this->author = $author;
        $this->status = $status;
    }

    public function display($id) {
        echo "ID: {$id} // Title: {$this->title} // Author: {$this->author} // Status: {$this->status}\n\n";
    }

    public function setStatus($status) {
        if (in_array($status, ['available', 'not available'])) {
            $this->status = $status;
        } else {
            echo "Wrong status. Please insert correct status.\n";
        }
    }
}


// Uzdevumu saraksts:
// 1. Atkļūdojiet "Library" aplikāciju, lai to varētu lietot un visas izvēlnes strādātu atbilstoši nosaukumiem un bez kļūdas paziņojumiem.
// 2. Pilnveidojiet jeb refaktorējiet aplikācijas kodu tā, lai switch..case blokos esošā loģika tiktu iznesta atsevišķās funkcijās ārpus cikla.
// 3. Pievieno jaunu izvēlni un funkcionalitāti - "set status". To izvēloties, lietotājam tiek dota iespēja uzstādīt izvēlētā uzdevuma statusu. Statusa nosaukumam ir tikai divas iespējamas vērtības: "available" un "not available". Pievienojot jaunu grāmatu pēc noklusējuma tai jābūt statusā "available".
// 4. Uzlabojiet datu struktūru tā, lai katras grāmatas dati tiktu glabāti klases instancēs nevis asociatīvajos masīvos. $books masīvs drīkst palikt nemainīgs ar indeksiem 1, 2, 3 utt., pēc kuriem joprojām grāmatas varēs meklēt. Klasē jābūt tikai trim atribūtiem: 'title', 'author' un 'status'.
// Klasi veidojiet atsevišķā failā Book.php un ar 'require_once' iekļaujiet to aplikācijas failā.
// Papildus kontruktoram, klasē ir jābūt metodēm 'display' un 'setStatus'.