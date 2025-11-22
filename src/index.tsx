import { registerPlugin } from "@wordpress/plugins";
import { Button } from "@wordpress/components";
import { Sparkles } from "lucide-react";
import "./style.css";
import React, { useEffect } from "react";
import { createPortal } from "react-dom";
import { useOptions } from "./options";
import analyzeText from "./analyze-text";

const AnalyzeButton = () => {
  const [headerContainer, setHeaderContainer] = React.useState(null);
  const { options, loading, setLoading } = useOptions();

  useEffect(() => {
    const checkForContainer = () => {
      // Try multiple selectors for the header toolbar
      const selectors = [
        ".editor-header__settings", // Standard
        ".editor-header__toolbar", // Alternative
        ".interface-header-toolbar", // Newer WP
      ];

      let container = null;
      for (const selector of selectors) {
        container = document.querySelector(selector);
        if (container) {
          break;
        }
      }

      if (container) {
        setHeaderContainer(container as any);
      }
    };

    // Check immediately
    checkForContainer();

    // Check every 500ms for 5 seconds
    const interval = setInterval(checkForContainer, 500);
    setTimeout(() => clearInterval(interval), 5000);

    return () => clearInterval(interval);
  }, []);


  const handleAnalizeText = async () => {
    setLoading(true);
    try {
      await analyzeText(options as any);
    } catch (error) {
      console.error("Error during analysis:", error);
    } finally {
      setLoading(false);
    }
  };

  if (!headerContainer) return null;

  return createPortal(
    <Button
      variant="secondary"
      onClick={handleAnalizeText}
      className="franbot-header-button"
      disabled={loading || options?.api_key === "" || options?.model === "" || options?.instructions === "" || options?.style_guide === ""}
      style={{
        marginRight: "8px",
        height: "32px",
        alignSelf: "center",
        ...(loading
          ? {
              cursor: "wait",
              opacity: 0.7,
              pointerEvents: "none",
            }
          : {}),
      }}
    >
      <Sparkles className="w-4 h-4 mr-2" />
      Analizar texto
    </Button>,
    headerContainer
  );
};

registerPlugin("franbot", {
  render: AnalyzeButton,
});
