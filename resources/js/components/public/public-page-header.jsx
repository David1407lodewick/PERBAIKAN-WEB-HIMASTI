import TechConstellation from "@/components/public/tech-constellation";
import GorgaBand from "@/components/public/gorga-band";

export default function PublicPageHeader({ kicker, title, description }) {
    return (
        <header className="relative overflow-hidden bg-aurora text-white">
            <div
                aria-hidden="true"
                className="pointer-events-none absolute -top-24 -left-24 size-[28rem] rounded-full bg-volt/20 blur-3xl animate-[float-soft_7s_ease-in-out_infinite]"
            />
            <div
                aria-hidden="true"
                className="pointer-events-none absolute -right-32 bottom-0 size-[32rem] rounded-full bg-aqua/12 blur-3xl animate-[float-soft_9s_ease-in-out_infinite_reverse]"
            />

            {/* Tekstur rekayasa pada pita kepala halaman */}
            <div aria-hidden="true" className="tech-grid-invert pointer-events-none absolute inset-0" />
            <TechConstellation
                aria-hidden="true"
                className="pointer-events-none absolute -top-10 right-[-4rem] hidden w-[26rem] text-white opacity-40 lg:block"
            />

            <div className="public-container relative pt-28 pb-24 md:pt-36 md:pb-32" data-reveal>
                <span className="accent-rule" aria-hidden="true" />
                {kicker ? <p className="public-kicker mt-4 text-aqua">{kicker}</p> : null}
                <h1 className="text-gradient-volt mt-4 max-w-4xl font-editorial text-5xl leading-[1.02] font-semibold md:text-7xl">
                    {title}
                </h1>
                {description ? (
                    <p className="mt-6 max-w-2xl text-sm leading-8 text-white/90 md:text-base">
                        {description}
                    </p>
                ) : null}
            </div>
            <GorgaBand
                className="absolute inset-x-0 bottom-0 text-white"
                size="h-12 md:h-20"
            />
        </header>
    );
}
