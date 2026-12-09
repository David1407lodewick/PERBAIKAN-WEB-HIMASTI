import FormActions from "@/components/admin/form-actions";
import FormSection from "@/components/admin/form-section";
import ImageUploadField from "@/components/admin/image-upload-field";
import AdminPageHeader from "@/components/admin/page-header";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import AppLayout from "@/layouts/app-layout";
import { MAX_IMAGE_UPLOAD_MB, MEDIA_RATIO, ratioHint } from "@/lib/media-ratio";
import { getSocialBrand } from "@/lib/social";
import { useForm, usePage } from "@inertiajs/react";
import { route } from "ziggy-js";

export default function OrganizationProfileEditPage() {
    const { profile } = usePage().props;
    const { data, setData, post, processing, errors } = useForm({
        _method: "put",
        organization_name: profile?.organization_name ?? "",
        short_name: profile?.short_name ?? "",
        tagline: profile?.tagline ?? "",
        cabinet_name: profile?.cabinet_name ?? "",
        period: profile?.period ?? "",
        description: profile?.description ?? "",
        history: profile?.history ?? "",
        vision: profile?.vision ?? "",
        mission: profile?.mission ?? "",
        logo: null,
        chairman_message: profile?.chairman_message ?? "",
        address: profile?.address ?? "",
        email: profile?.email ?? "",
        phone: profile?.phone ?? "",
        instagram_url: profile?.instagram_url ?? "",
        youtube_url: profile?.youtube_url ?? "",
    });

    const submit = (event) => {
        event.preventDefault();
        post(route("admin.organization-profile.update"));
    };

    const renderError = (key) => errors[key] ? <p className="text-sm text-red-500">{errors[key]}</p> : null;

    return (
        <AppLayout>
            <div className="space-y-6">
                <AdminPageHeader
                    title="Profil Organisasi"
                    description="Perbarui identitas, kontak, dan informasi utama organisasi yang tampil di website."
                />
                <form onSubmit={submit} className="space-y-6">
                    <FormSection title="Informasi Utama" description="Data dasar organisasi dan deskripsi singkat.">
                        <div className="grid gap-4 md:grid-cols-2">
                            {[
                                ["organization_name", "Nama Organisasi", "text"],
                                ["short_name", "Nama Singkat", "text"],
                                ["tagline", "Tagline", "text"],
                                ["cabinet_name", "Nama Kabinet", "text"],
                                ["period", "Periode", "text"],
                                ["email", "Email", "email"],
                                ["phone", "Telepon", "text"],
                                ["instagram_url", "URL Instagram", "url"],
                                ["youtube_url", "URL YouTube", "url"],
                            ].map(([key, label, type]) => {
                                const brand = getSocialBrand(key);

                                return (
                                    <div key={key} className="grid gap-2">
                                        <Label htmlFor={key} className="flex items-center gap-2">
                                            {brand ? <brand.Icon className="size-4 shrink-0" aria-hidden="true" /> : null}
                                            {brand ? brand.label : label}
                                        </Label>
                                        {brand ? (
                                            <div className="relative">
                                                <brand.Icon className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" aria-hidden="true" />
                                                <Input id={key} type={type} className="pl-9" value={data[key]} onChange={(event) => setData(key, event.target.value)} />
                                            </div>
                                        ) : (
                                            <Input id={key} type={type} value={data[key]} onChange={(event) => setData(key, event.target.value)} />
                                        )}
                                        {renderError(key)}
                                    </div>
                                );
                            })}
                        </div>
                    </FormSection>

                    <FormSection title="Media" description="Unggah logo organisasi dengan format gambar dan ukuran yang wajar.">
                        <ImageUploadField
                            id="logo"
                            label="Logo Organisasi"
                            file={data.logo}
                            onChange={(file) => setData("logo", file)}
                            fallbackPath={profile?.logo}
                            alt={profile?.organization_name ?? "Logo organisasi"}
                            emptyLabel="Belum ada logo"
                            previewClassName="h-40 rounded-lg object-contain p-4"
                            allowCrop={false}
                            recommendedRatio={MEDIA_RATIO.organizationLogo.ratio}
                            ratioLabel={ratioHint(MEDIA_RATIO.organizationLogo)}
                            maxSizeMB={MAX_IMAGE_UPLOAD_MB}
                            error={errors.logo}
                        />
                    </FormSection>

                    <FormSection title="Konten Publik" description="Konten ini ditampilkan pada halaman profil dan landing page.">
                        <div className="grid gap-4">
                            {[
                                ["description", "Deskripsi Singkat", 4],
                                ["history", "Sejarah", 5],
                                ["vision", "Visi", 4],
                                ["mission", "Misi", 4],
                                ["chairman_message", "Sambutan Ketua", 5],
                                ["address", "Alamat", 3],
                            ].map(([key, label, rows]) => (
                                <div key={key} className="grid gap-2">
                                    <Label htmlFor={key}>{label}</Label>
                                    <Textarea id={key} rows={rows} value={data[key]} onChange={(event) => setData(key, event.target.value)} />
                                    {renderError(key)}
                                </div>
                            ))}
                        </div>
                    </FormSection>

                    <FormActions processing={processing} submitLabel="Simpan Profil" processingLabel="Menyimpan Profil..." />
                </form>
            </div>
        </AppLayout>
    );
}
