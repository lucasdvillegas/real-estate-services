export interface PropertyFeatureType {
    id: number;
    code: string;
    name: string;
    icon?: string | null;
}

export interface PropertyFeature extends PropertyFeatureType {
    created_at?: string;
    updated_at?: string;
}
