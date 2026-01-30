<?php
/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 *
 * @package    open20\amos\organizzazioni\migrations
 * @category   CategoryName
 */

use open20\amos\core\migration\libs\common\MigrationCommon;
use yii\db\Migration;

/**
 * Class m240416_164108_fix_remove_cwh_organizzazioni
 */
class m240416_164108_fix_remove_cwh_organizzazioni extends Migration
{
    private $tablename = 'cwh_config';
    
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        
        try {
            $this->delete ($this->tablename, ['tablename' => "profilo"]);
        } catch (\Exception $e) {
            MigrationCommon::printConsoleMessage("Errore durante l'aggiornamento della configurazione CWH per amos-organizzazioni");
            MigrationCommon::printConsoleMessage($e->getMessage());
            return false;
        }
        
        return true;
    }
    
    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        echo "m240416_164108_fix_remove_cwh_organizzazioni cannot be reverted.\n";
        return false;
    }
}