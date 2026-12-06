<?php

namespace Modules\Courriels\Tests\Feature;

use Modules\Courriels\Support\MessageMime;
use Tests\TestCase;

class MessageMimeTest extends TestCase
{
    public function test_un_message_multipart_donne_le_texte_brut_decode(): void
    {
        $brut = implode("\r\n", [
            'From: =?UTF-8?B?RGlyZWN0aW9uIGRlcyBJbXDDtHRz?= <dgi@exemple.test>',
            'To: constant@exemple.test',
            'Subject: =?ISO-8859-1?Q?Rappel_=E9ch=E9ance_TVA?=',
            'Date: Thu, 03 Dec 2026 09:15:00 +0000',
            'Message-ID: <abc123@exemple.test>',
            'MIME-Version: 1.0',
            'Content-Type: multipart/mixed; boundary="mixte"',
            '',
            '--mixte',
            'Content-Type: multipart/alternative;',
            ' boundary=alt',
            '',
            '--alt',
            'Content-Type: text/plain; charset=utf-8',
            'Content-Transfer-Encoding: quoted-printable',
            '',
            'Bonjour, la d=C3=A9claration de TVA est attendue avant le 15 d=C3=A9cembre.=',
            ' Merci.',
            '--alt',
            'Content-Type: text/html; charset=utf-8',
            '',
            '<p>Version <b>HTML</b></p>',
            '--alt--',
            '--mixte',
            'Content-Type: application/pdf; name="avis.pdf"',
            'Content-Disposition: attachment; filename="avis.pdf"',
            'Content-Transfer-Encoding: base64',
            '',
            'JVBERi0xLjQK',
            '--mixte--',
            '',
        ]);

        $message = MessageMime::analyser($brut);

        $this->assertSame('Direction des Impôts', $message['expediteur_nom']);
        $this->assertSame('dgi@exemple.test', $message['expediteur_email']);
        $this->assertSame('Rappel échéance TVA', $message['sujet']);
        $this->assertSame('<abc123@exemple.test>', $message['message_id']);
        $this->assertSame('Bonjour, la déclaration de TVA est attendue avant le 15 décembre. Merci.', $message['corps']);
        $this->assertSame('2026-12-03 09:15', $message['recu_le']?->format('Y-m-d H:i'));
    }

    public function test_un_message_html_en_base64_est_converti_en_texte(): void
    {
        $html = mb_convert_encoding('<html><head><style>p{color:red}</style></head><body><p>Réunion lundi&nbsp;10h</p><p>Cordialement</p></body></html>', 'ISO-8859-1', 'UTF-8');
        $brut = "From: banque@exemple.test\nSubject: Rendez-vous\nContent-Type: text/html; charset=\"iso-8859-1\"\nContent-Transfer-Encoding: base64\n\n".chunk_split(base64_encode($html), 76, "\n");

        $message = MessageMime::analyser($brut);

        $this->assertNull($message['expediteur_nom']);
        $this->assertSame('banque@exemple.test', $message['expediteur_email']);
        $this->assertSame("Réunion lundi 10h\nCordialement", $message['corps']);
        $this->assertNull($message['recu_le']);
    }
}
