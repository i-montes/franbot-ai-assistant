import { FranbotOptions } from "../options";
import { dispatch, select } from "@wordpress/data";
import { validateSettings } from "./validations";

export default async function analyzeText(settings: FranbotOptions) {
  try {
    // 1. Obtener bloques PRIMERO para asegurar que tenemos la última versión del editor
    const blocks = select("core/block-editor").getBlocks();

    const { error, blocks: filteredBlocks } = validateSettings(
      blocks,
      settings
    );

    if (error) {
      console.error(error);
      return;
    }

    // 2. Guardar cambios (auto-save)
    try {
      await (dispatch("core/editor") as any).savePost();
    } catch (e) {
      console.warn(
        "No se pudo guardar el post automáticamente, continuando con el análisis...",
        e
      );
    }

    // Find the main editor content area
    // We target the interface skeleton content which wraps the editor canvas
    const editorContent = document.querySelector(
      ".interface-interface-skeleton__content"
    );

    if (editorContent) {
      // Add visual effect class
      editorContent.classList.add("franbot-is-analyzing");
      // Add inert attribute to completely disable interaction
      editorContent.setAttribute("inert", "true");
    }

    for (const block of blocks) {
      console.log(Object.keys(block));
    }
  } catch (error) {
    // Always unlock the editor, even if there was an error
    (dispatch("core/editor") as any).unlockPostSaving("franbot-analysis");

    // Remove locking and visual effects
    const editorContent = document.querySelector(
      ".interface-interface-skeleton__content"
    );
    if (editorContent) {
      editorContent.classList.remove("franbot-is-analyzing");
      editorContent.removeAttribute("inert");
    }

    console.log("Editor desbloqueado");
  }
}
