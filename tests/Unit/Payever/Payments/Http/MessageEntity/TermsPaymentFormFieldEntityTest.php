<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\MessageEntity;

use Payever\Sdk\Payments\Http\MessageEntity\TermsPaymentFormFieldEntity;
use Payever\Tests\Unit\Payever\Core\Http\AbstractMessageEntityTestCase;

/**
 * Class TermsPaymentFormFieldEntityTest
 *
 * @see \Payever\Sdk\Payments\Http\MessageEntity\TermsPaymentFormFieldEntity
 */
class TermsPaymentFormFieldEntityTest extends AbstractMessageEntityTestCase
{
    protected static $scheme = array(
        'field_name' => 'name',
        'field_text' => 'text',
        'required' => true,
        'type' => 'checkbox',
    );

    public function getEntity()
    {
        return new TermsPaymentFormFieldEntity();
    }

    /**
     * The getRequired() method returns the field's own flag, while getRequiredFields() returns the validation list.
     */
    public function testGetRequiredReturnsFieldFlag()
    {
        $field = new TermsPaymentFormFieldEntity(['field_name' => 'terms', 'required' => true]);

        $this->assertTrue($field->getRequired());
        $this->assertSame([], $field->getRequiredFields());
        $this->assertTrue($field->isValid());
    }

    public function testGetRequiredFalseAndMissing()
    {
        $this->assertFalse((new TermsPaymentFormFieldEntity(['required' => false]))->getRequired());
        $this->assertNull((new TermsPaymentFormFieldEntity())->getRequired());
    }
}
