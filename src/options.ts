import apiFetch from '@wordpress/api-fetch';
import { useState, useEffect, useCallback } from '@wordpress/element';

export interface FranbotOptions {
    api_key: string;
    api_url: string;
    api_timeout: number;
    model: string;
    effort: 'low' | 'medium' | 'high';
    verbosity: 'low' | 'medium' | 'high';
    store: boolean;
    style_guide: string;
    instructions: string;
    max_suggestions: number;
    confidence_threshold: number;
    severity_filter: 'all' | 'critical' | 'major' | 'minor';
    allow_replace: boolean;
    allow_insert: boolean;
    allow_delete: boolean;
    allow_block_conversion: boolean;
    analyze_paragraphs: boolean;
    analyze_headings: boolean;
    analyze_lists: boolean;
    exclude_code: boolean;
    exclude_shortcodes: boolean;
    require_analysis: boolean;
}

interface WordPressSettings {
    [key: string]: any;
}

export const useOptions = () => {
    const [options, setOptions] = useState<FranbotOptions | null>(null);
    const [loading, setLoading] = useState<boolean>(true);
    const [error, setError] = useState<string | null>(null);
    const [blocks, setBlocks] = useState<any[]>([]);

    const fetchOptions = useCallback(async () => {
        setLoading(true);
        setError(null);
        
        try {
            // Obtener opciones desde la API REST de WordPress
            const response = await apiFetch<WordPressSettings>({
                path: '/wp/v2/settings',
                method: 'GET'
            });

            const newOptions: FranbotOptions = {
                api_key: response.franbot_api_key || '',
                api_url: response.franbot_api_url || '',
                api_timeout: response.franbot_api_timeout || 30,
                model: response.franbot_model || 'gpt-4-edit',
                effort: response.franbot_effort || 'medium',
                verbosity: response.franbot_verbosity || 'medium',
                store: response.franbot_store || false,
                style_guide: response.franbot_style_guide || '',
                instructions: response.franbot_instructions || '',
                max_suggestions: response.franbot_max_suggestions || 3,
                confidence_threshold: response.franbot_confidence_threshold || 0.7,
                severity_filter: response.franbot_severity_filter || 'all',
                allow_replace: response.franbot_allow_replace !== false,
                allow_insert: response.franbot_allow_insert !== false,
                allow_delete: response.franbot_allow_delete !== false,
                allow_block_conversion: response.franbot_allow_block_conversion || false,
                analyze_paragraphs: response.franbot_analyze_paragraphs !== false,
                analyze_headings: response.franbot_analyze_headings !== false,
                analyze_lists: response.franbot_analyze_lists !== false,
                exclude_code: response.franbot_exclude_code !== false,
                exclude_shortcodes: response.franbot_exclude_shortcodes !== false,
                require_analysis: response.franbot_require_analysis || false,
            };

            setOptions(newOptions);
        } catch (err) {
            console.error('Error fetching Franbot options:', err);
            setError(err instanceof Error ? err.message : 'Error desconocido al cargar opciones');
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        fetchOptions();
    }, [fetchOptions]);

    return { options, loading, setLoading, error, refetch: fetchOptions, blocks, setBlocks };
};
