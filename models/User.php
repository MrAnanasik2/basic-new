<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $email
 * @property string $password_hash
 * @property string|null $phone
 * @property int $role_id
 *
 * @property Rental[] $rentals
 * @property Role $role
 */

class User extends \yii\db\ActiveRecord implements IdentityInterface

{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone'], 'default', 'value' => null],
            [['email', 'password_hash', 'role_id'], 'required'],
            [['role_id'], 'integer'],
            [['email', 'password_hash'], 'string', 'max' => 255],
            [['phone', 'name'], 'string', 'max' => 20],
            [['email'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::class, 'targetAttribute' => ['role_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'phone' => 'Phone',
            'role_id' => 'Role ID',
        ];
    }

    /**
     * Gets query for [[Rentals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::class, ['user_id' => 'id']);
    }

    public static function findIdentity($id)
{
    return static::findOne($id);
}

public static function findIdentityByAccessToken($token, $type = null)
{
    return null; // токены не используем
}

public function getId()
{
    return $this->id;
}

public function getAuthKey()
{
    return null; // поле auth_key в таблице отсутствует
}

public function validateAuthKey($authKey)
{
    return false;
}

public function validatePassword($password)
{
    return $password === $this->password_hash;
}
    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    public function isAdmin()
    {
        return $this->role_id == 1; // id роли администратора
    }

}
