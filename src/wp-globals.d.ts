declare const wp: {
  data: {
    select: (store: string) => any;
    dispatch: (store: string) => {
      lockPostSaving: (lockName: string) => void;
      unlockPostSaving: (lockName: string) => void;
      clearSelectedBlock: () => void;
    };
  };
  apiFetch: (options: {
    path: string;
    method: string;
    data?: any;
  }) => Promise<any>;
  element: {
    createPortal: (children: any, container: any) => any;
  };
};
