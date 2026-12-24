import { renderToPipeableStream } from "react-dom/server";
import { Writable } from "stream";
import { StaticRouter } from "react-router-dom/server";
import { HelmetProvider, type HelmetServerState } from "react-helmet-async";
import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import { TooltipProvider } from "@/components/ui/tooltip";
import { AppContent } from "./App";

export interface RenderResult {
  html: string;
  head: {
    title: string;
    meta: string;
    link: string;
    script: string;
  };
}

export async function render(url: string, basename?: string): Promise<RenderResult> {
  const helmetContext: { helmet?: HelmetServerState } = {};
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
        enabled: false,
      },
    },
  });

  const location = basename && basename !== "/"
    ? `${basename.replace(/\/$/, "")}${url === "/" ? "/" : url}`
    : url;

  const html = await new Promise<string>((resolve, reject) => {
    let output = "";
    const stream = new Writable({
      write(chunk, _encoding, callback) {
        output += chunk.toString();
        callback();
      },
    });
    stream.on("finish", () => resolve(output));
    stream.on("error", reject);

    const { pipe, abort } = renderToPipeableStream(
      <HelmetProvider context={helmetContext}>
        <QueryClientProvider client={queryClient}>
          <TooltipProvider>
            <StaticRouter location={location} basename={basename && basename !== "/" ? basename.replace(/\/$/, "") : undefined}>
              <AppContent />
            </StaticRouter>
          </TooltipProvider>
        </QueryClientProvider>
      </HelmetProvider>,
      {
        onAllReady() {
          pipe(stream);
        },
        onShellError(err) {
          reject(err);
        },
        onError(err) {
          // Ignore non-fatal suspense cancellation errors after abort
          if (String(err).includes("abort")) return;
        },
      }
    );

    setTimeout(() => {
      abort();
    }, 10000);
  });

  const { helmet } = helmetContext;
  return {
    html,
    head: {
      title: helmet?.title?.toString() || "",
      meta: helmet?.meta?.toString() || "",
      link: helmet?.link?.toString() || "",
      script: helmet?.script?.toString() || "",
    },
  };
}
