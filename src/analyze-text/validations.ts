import { FranbotOptions } from "../options";

export const validateSettings = (blocks: any[], settings: FranbotOptions) => {
  // 3. Validar configuración básica
  if (!settings.api_key) {
    console.error("Falta la API Key.");
    return { error: "API Key requerida." };
  }

  if (!settings.model) {
    console.error("Falta el modelo.");
    return { error: "Modelo requerido." };
  }

  // 4. Filtrar bloques según configuraciones
  let filteredBlocks = blocks;

  // Excluir bloques de código
  if (settings.exclude_code) {
    filteredBlocks = filteredBlocks.filter((b: any) => b.blockType !== "code");
  }

  // Excluir shortcodes
  if (settings.exclude_shortcodes) {
    filteredBlocks = filteredBlocks.filter(
      (b: any) =>
        !b.originalContent.includes("[") || !b.originalContent.includes("]")
    );
  }

  // Filtrar por tipos permitidos
  filteredBlocks = filteredBlocks.filter((b: any) => {
    if (b.name === "core/paragraph" && settings.analyze_paragraphs) return true;
    if (b.name === "core/heading" && settings.analyze_headings) return true;
    if (b.name === "core/list" && settings.analyze_lists) return true;
    if (b.name === "core/list-item" && settings.analyze_lists) return true;

    return false;
  });

  return { error: null, blocks: filteredBlocks };
};
