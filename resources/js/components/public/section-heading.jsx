import { cn } from "@/lib/utils";

export default function SectionHeading({
    kicker,
    title,
    description,
    align = "left",
    className,
    titleClassName,
}) {
    return (
        <div
            className={cn(
                "space-y-4",
                align === "center" ? "mx-auto max-w-3xl text-center" : "max-w-3xl",
                className
            )}
            data-reveal
        >
            {kicker ? (
                <div className={cn("flex flex-col gap-3", align === "center" ? "items-center" : "items-start")}>
                    <span className="accent-rule" aria-hidden="true" />
                    {/* Label dilengkapi garis rambut bersimpul, meniru penanda
                        pada diagram teknik. */}
                    <div className={cn("flex w-full items-center gap-4", align === "center" && "justify-center")}>
                        <p className="public-kicker shrink-0">{kicker}</p>
                        {align !== "center" ? (
                            <span aria-hidden="true" className="tech-rule hidden min-w-16 flex-1 sm:block" />
                        ) : null}
                    </div>
                </div>
            ) : null}
            <h2 className={cn("font-editorial text-3xl leading-none font-semibold text-ink sm:text-4xl md:text-6xl", titleClassName)}>
                {title}
            </h2>
            {description ? (
                <p className="max-w-2xl text-xs leading-6 text-slate-600 sm:text-sm sm:leading-7 md:text-base">
                    {description}
                </p>
            ) : null}
        </div>
    );
}
