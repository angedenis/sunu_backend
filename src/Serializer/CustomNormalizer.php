<?php

// src/Serializer/CustomNormalizer.php

namespace App\Serializer;

use App\Entity\CategoriesPrestations;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class CustomNormalizer implements NormalizerInterface
{
    private array $defaultContext;
    
    public function __construct(array $defaultContext = [])
    {
        $this->defaultContext = $defaultContext;
    }
    
    public function normalize($object, string $format = null, array $context = []): float|array|\ArrayObject|bool|int|string|null
    {
        // Merge the default context with the current context
        $context = array_merge($this->defaultContext, $context);
        
        // dd($context);
        
        // Customize the normalization logic globally
        return [
                $context['custom_label'] ?? 'hydra:member' => $object['hydra:member'],
            // Add other customizations as needed
        ];
    }
    
    public function supportsNormalization($data, string $format = null, array $context = []): bool
    {
        // Customize the conditions for supporting normalization
        // return is_array($data) && isset($data['hydra:member']);
        return $data instanceof CategoriesPrestations;
    }
    
    /**
     * @param string|null $format
     * @return array
     */
    public function getSupportedTypes(?string $format): array
    {
        // TODO: Implement getSupportedTypes() method.
        return [];
    }
}
