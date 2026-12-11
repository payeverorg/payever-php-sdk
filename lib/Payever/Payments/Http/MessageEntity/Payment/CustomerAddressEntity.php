<?php

/**
 * PHP version 7.1 and later
 *
 * @category  MessageEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\MessageEntity\Payment;

use Payever\Sdk\Core\Base\MessageEntity;

/**
 * This class represents Shipping Address Entity
 *
 * @method string getSalutation()
 * @method string getFirstName()
 * @method string getLastName()
 * @method string getOrganizationName()
 * @method string getStreet()
 * @method string getStreetNumber()
 * @method string getZip()
 * @method string getCountry()
 * @method string getCity()
 * @method string getRegion()
 * @method string getStreetLine2()
 * @method string getStreetName()
 * @method string getHouseExtension()
 * @method $this  setSalutation(string $salutation)
 * @method $this  setFirstName(string $firstName)
 * @method $this  setLastName(string $lastName)
 * @method $this  setOrganizationName(string $value)
 * @method $this  setStreet(string $street)
 * @method $this  setStreetNumber(string $streetNumber)
 * @method $this  setZip(string $zip)
 * @method $this  setCountry(string $country)
 * @method $this  setCity(string $city)
 * @method $this  setRegion(string $region)
 * @method $this  setStreetLine2(string $addressLine2)
 * @method $this  setStreetName(string $streetName)
 * @method $this  setHouseExtension(string $houseExtension)
 */
class CustomerAddressEntity extends MessageEntity
{
    /** @var string $salutation */
    protected $salutation;

    /** @var string $firstName */
    protected $firstName;

    /** @var string $lastName */
    protected $lastName;

    /** @var string $organizationName */
    protected $organizationName;

    /** @var string $street */
    protected $street;

    /** @var string $streetNumber */
    protected $streetNumber;

    /** @var string $zip */
    protected $zip;

    /** @var string $country */
    protected $country;

    /** @var string $city */
    protected $city;

    /** @var string $region */
    protected $region;

    /** @var string $streetLine2 */
    protected $streetLine2;

    /** @var string $streetName */
    protected $streetName;

    /** @var string $houseExtension */
    protected $houseExtension;

    /**
     * Returns the fields every address needs; the postcode is not required because some countries have none.
     *
     * @return string[]
     */
    public function getRequiredFields(): array
    {
        return [
            'first_name',
            'last_name',
            'street',
            'city',
            'country',
        ];
    }
}
