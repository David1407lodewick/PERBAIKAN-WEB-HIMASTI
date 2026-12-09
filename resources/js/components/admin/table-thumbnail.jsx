import MediaPreview from "@/components/media-preview";
import { cn } from "@/lib/utils";

export default function TableThumbnail({
    path,
    alt,
    emptyLabel = "Tanpa gambar",
    className = "h-16 w-24 rounded-md object-cover",
    containerClassName = "",
}) {
    return (
        <div className={cn("w-24 shrink-0", containerClassName)}>
            <MediaPreview
                fallbackPath={path}
                alt={alt}
                emptyLabel={emptyLabel}
                className={className}
            />
        </div>
    );
}
