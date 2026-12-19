<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['email', 'password_hash', 'role_id'], 'required'],
            [['role_id'], 'integer'],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['email'], 'string', 'max' => 255],
            [['password_hash'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 20],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Электронная почта',
            'password_hash' => 'Пароль',
            'phone' => 'Телефон',
            'role_id' => 'Роль',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['email' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    public function isAdmin()
    {
        $role = $this->role;

        if (!$role) {
            return false;
        }

        $roleName = mb_strtolower(trim($role->name), 'UTF-8');

        return in_array($roleName, [
            'admin',
            'administrator',
            'администратор'
        ], true);
    }

    public function validatePassword($password)
    {
        $hash = $this->password_hash;

        if (!is_string($hash) || $hash === '') {
            return false;
        }

        // Проверяем bcrypt-хеш
        if (preg_match('/^\$2[axy]\$/', $hash)) {
            return Yii::$app->security->validatePassword(
                $password,
                $hash
            );
        }

        // Поддержка старых паролей в открытом виде
        if (hash_equals($hash, $password)) {

            $this->password_hash =
                Yii::$app->security->generatePasswordHash($password);

            $this->save(false, ['password_hash']);

            return true;
        }

        return false;
    }
}
