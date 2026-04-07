<?php
declare(strict_types=1);

namespace LemonInterop\Model\Entity;

use Cake\ORM\Entity;

/**
 * LexinfoValue Entity
 *
 * @property int $id
 * @property string|null $category
 * @property string $uri
 * @property string|null $label
 * @property string|null $code
 * @property string|null $description
 */
class LexinfoValue extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'category' => true,
        'uri' => true,
        'label' => true,
        'code' => true,
        'description' => true,
    ];
}
