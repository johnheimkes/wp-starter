<?php

declare(strict_types=1);

namespace StarterTests;

use StarterCore\Content\ContactDetails;

final class ContactDetailsTest extends TestCase
{
    private ContactDetails $contact;

    protected function setUp(): void
    {
        parent::setUp();
        $this->contact = new ContactDetails();
        $this->setOption(ContactDetails::OPTION, [
            'phone'   => '(612) 555-0199',
            'email'   => 'hi@acme.test',
            'address' => "1 Main St\nMinneapolis",
            'hours'   => "Mon–Fri 9am–5pm\nSat 10am–2pm",
        ]);
    }

    public function testPhoneAndEmailBecomeLinks(): void
    {
        $html = (string) $this->contact->value(['fields' => 'phone,email']);

        $this->assertStringContainsString('<a href="tel:6125550199">(612) 555-0199</a>', $html);
        $this->assertStringContainsString('<a href="mailto:', $html);
        $this->assertStringContainsString('<br>', $html);
    }

    public function testAddressKeepsItsLineBreaks(): void
    {
        $this->assertSame("1 Main St<br>\nMinneapolis", $this->contact->value(['fields' => 'address']));
    }

    public function testHoursKeepTheirLineBreaks(): void
    {
        $this->assertSame("Mon–Fri 9am–5pm<br>\nSat 10am–2pm", $this->contact->value(['fields' => 'hours']));
    }

    public function testNothingSavedKeepsTheBlockText(): void
    {
        $this->setOption(ContactDetails::OPTION, null);

        $this->assertNull($this->contact->value(['fields' => 'phone,email']));
    }

    public function testSanitizeDropsAnInvalidEmail(): void
    {
        $clean = $this->contact->sanitize(['phone' => ' 555 ', 'email' => 'not an email', 'address' => "A\nB", 'hours' => "<b>9–5</b>\nSat"]);

        $this->assertSame(['phone' => '555', 'email' => '', 'address' => "A\nB", 'hours' => "9–5\nSat"], $clean);
    }

    public function testBoundParagraphShowsTheSavedDetails(): void
    {
        $html = do_blocks(
            '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/contact","args":{"fields":"phone"}}}}} -->'
            . '<p>(555) 555-5555</p><!-- /wp:paragraph -->'
        );

        $this->assertStringContainsString('(612) 555-0199', $html);
        $this->assertStringNotContainsString('(555) 555-5555', $html);
    }
}
