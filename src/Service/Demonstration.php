<?php
declare(strict_types=1);
namespace App\Service;

use GalacticShrine\Ender\Bridge\GsId\GsIdFactory;
use GalacticShrine\Ender\Security\Authorization\AuthorizationChecker;
use GalacticShrine\Ender\Security\Authorization\RolePermissionProvider;
use GalacticShrine\Ender\Security\Principal;
use PDO;
use stdClass;
use RuntimeException;

final readonly class Demonstration
{
    public function __construct(private string $ProjectDirectory) {}
    public function Run(): string
    {
        ob_start();
        try {
            
            $Principal = new Principal((new GsIdFactory())->Generate(), ['ROLE_MODERATOR']);
            $Permissions = new RolePermissionProvider();
            $Permissions->SetRole('ROLE_MODERATOR', ['forum.topic.moderate']);
            $Checker = new AuthorizationChecker($Permissions);
            $Checker->Require($Principal, 'forum.topic.moderate');
            echo "Access granted.\n";
            
            return (string) ob_get_contents();
        } finally { ob_end_clean(); }
    }
}
