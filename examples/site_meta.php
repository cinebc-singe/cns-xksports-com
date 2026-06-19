<?php
/**
 * 站点元信息管理模块
 * 用于存储和获取网站的基础配置与描述信息
 */

namespace App\Config;

class SiteMeta
{
    /**
     * 站点基础配置数组
     * @var array
     */
    private static array $config = [
        'site' => [
            'name' => '星空体育app',
            'domain' => 'cns-xksports.com',
            'language' => 'zh-CN',
            'charset' => 'UTF-8',
        ],
        'meta' => [
            'description' => '提供专业的体育资讯与数据分析服务',
            'keywords' => ['星空体育app', '体育数据', '体育资讯'],
            'author' => 'XK Sports Team',
            'version' => '1.2.0',
        ],
        'contact' => [
            'email' => 'support@cns-xksports.com',
            'phone' => '+86-400-123-4567',
        ],
        'social' => [
            'wechat' => 'xksports_official',
            'weibo' => '@星空体育',
        ],
    ];

    /**
     * 获取完整配置数组
     * @return array
     */
    public static function getAll(): array
    {
        return self::$config;
    }

    /**
     * 根据键路径获取配置值
     * @param string $key 点分隔的键路径，如 'site.name'
     * @param mixed $default 默认值
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }

    /**
     * 生成简短的站点描述文本
     * 用于SEO或页面头部的描述标签
     * @return string
     */
    public static function generateDescription(): string
    {
        $siteName = self::get('site.name', '未知站点');
        $metaDesc = self::get('meta.description', '');
        $keywords = self::get('meta.keywords', []);

        $parts = [];

        if ($siteName) {
            $parts[] = $siteName;
        }

        if ($metaDesc) {
            $parts[] = $metaDesc;
        }

        if (!empty($keywords)) {
            $keywordStr = implode('、', array_slice($keywords, 0, 3));
            $parts[] = '关键词：' . $keywordStr;
        }

        $description = implode(' - ', $parts);

        // 限制描述长度
        if (mb_strlen($description, 'UTF-8') > 150) {
            $description = mb_substr($description, 0, 147, 'UTF-8') . '...';
        }

        return htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 生成针对特定页面的描述文本
     * @param string $pageName 页面名称
     * @param string $customDesc 自定义描述
     * @return string
     */
    public static function generatePageDescription(string $pageName, string $customDesc = ''): string
    {
        $baseDesc = self::generateDescription();

        if ($customDesc) {
            $pageDesc = $pageName . ' - ' . $customDesc . ' | ' . $baseDesc;
        } else {
            $pageDesc = $pageName . ' | ' . $baseDesc;
        }

        return htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 获取示例数据（用于演示）
     * @return array
     */
    public static function getSampleData(): array
    {
        return [
            'title' => self::get('site.name'),
            'url' => 'https://' . self::get('site.domain'),
            'description' => self::generateDescription(),
            'keywords' => self::get('meta.keywords', []),
        ];
    }
}

// 示例用法（仅当直接运行此文件时）
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    echo "=== 站点元信息示例 ===\n\n";
    
    echo "站点名称: " . SiteMeta::get('site.name') . "\n";
    echo "站点域名: " . SiteMeta::get('site.domain') . "\n\n";
    
    echo "简短描述: " . SiteMeta::generateDescription() . "\n\n";
    
    echo "首页描述: " . SiteMeta::generatePageDescription('首页') . "\n";
    echo "关于我们描述: " . SiteMeta::generatePageDescription('关于我们', '了解星空体育app的发展历程') . "\n\n";
    
    echo "示例数据:\n";
    print_r(SiteMeta::getSampleData());
}